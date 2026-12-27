<?php

namespace App\Livewire\Prompts;

use App\Models\Comment;
use App\Models\Prompt;
use App\Models\PromptAccess;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class Show extends Component
{
    public $prompt;

    public $relatedPrompts;

    public $likes = 0;

    public $views = 0;

    public $isLiked = false;

    public $promptText;

    public $instructions;

    public $parameters;

    public $hasAccess = false;

    public $hasPurchased = false;

    // Rate limiting
    public $canCopy = false;

    public $remainingPrompts = 0;

    public $dailyLimit = 3;

    public $hasUnlimited = false;

    public $alreadyCopiedToday = false;

    public $limitReached = false;

    public string $newComment = '';

    public function mount($slug): void
    {
        $this->prompt = Prompt::where('slug', $slug)
            ->with(['user', 'category', 'aiModel'])
            ->firstOrFail();

        $user = Auth::user();
        $isAuthor = $user && $user->id === $this->prompt->user_id;
        $isFree = $this->prompt->price <= 0;

        // Check if user has purchased this prompt via transaction
        $this->hasPurchased = false;
        if ($user) {
            $this->hasPurchased = Transaction::where('user_id', $user->id)
                ->where('item_type', Prompt::class)
                ->where('item_id', $this->prompt->id)
                ->where('status', 'completed')
                ->exists();
        }

        // Check if user has VIP access via their plan (unlimited access)
        $hasVipAccess = $user && $user->hasAccessToVip();

        // Check if user has a PAID subscription plan (price > 0)
        // Only paid subscription plans grant access to paid prompts
        // Free plan (price = 0) can only view FREE prompts
        $hasSubscriptionAccess = false;
        if ($user && ! $hasVipAccess) {
            $plan = $user->getActivePlan();
            if ($plan && $plan->type === 'subscription' && $plan->price > 0) {
                // Paid subscription plan - user can access paid prompts within daily limit
                $promptLimit = $plan->getDailyPromptLimit();
                $hasSubscriptionAccess = $promptLimit > 0 || $promptLimit === -1;
            }
        }

        $this->hasAccess = $isAuthor || $isFree || $this->hasPurchased || $hasVipAccess || $hasSubscriptionAccess;

        $this->instructions = $this->prompt->instructions;

        // Rate limiting para prompts
        if ($user && $this->hasAccess) {
            // If user purchased the prompt, they have unlimited access to it
            if ($this->hasPurchased) {
                $this->hasUnlimited = true;
                $this->canCopy = true;
                $this->alreadyCopiedToday = false;
                $this->limitReached = false;
                $this->dailyLimit = 0; // Not applicable
                $this->remainingPrompts = 0; // Not applicable
            } else {
                $this->hasUnlimited = $user->hasUnlimitedPrompts();
                $this->dailyLimit = $user->getDailyPromptLimit();
                $this->remainingPrompts = $user->getRemainingPrompts();
                $this->alreadyCopiedToday = $user->hasAlreadyCopiedPrompt($this->prompt->id);
                $this->canCopy = $user->canCopyPrompt($this->prompt->id);
                $this->limitReached = ! $this->canCopy && ! $this->alreadyCopiedToday;
            }
        } elseif (! $user && $this->hasAccess) {
            // Usuario no logueado - no puede copiar
            $this->canCopy = false;
            $this->limitReached = true;
        }

        // Mostrar prompt solo si tiene acceso Y puede copiar (o ya lo copió hoy, o lo compró, o tiene VIP/suscripción)
        if ($this->hasAccess && ($this->canCopy || $this->alreadyCopiedToday || $isAuthor || $this->hasPurchased || $hasVipAccess || $hasSubscriptionAccess)) {
            $this->promptText = $this->prompt->prompt_text;
            $this->parameters = $this->prompt->parameters;
        } else {
            $this->promptText = null;
            $this->parameters = null;
        }

        // Incrementar vistas
        $this->prompt->increment('views');

        $this->views = $this->prompt->views;
        $this->likes = $this->prompt->likes;

        $this->isLiked = session()->has('liked_prompt_'.$this->prompt->id);

        $this->relatedPrompts = Prompt::where('category_id', $this->prompt->category_id)
            ->where('id', '!=', $this->prompt->id)
            ->where('status', 'active')
            ->limit(3)
            ->get();
    }

    public function incrementCopy()
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        // If user purchased this prompt, they can copy unlimited times
        if ($this->hasPurchased) {
            $this->prompt->increment('usage_count');
            $this->prompt->refresh();

            return;
        }

        // Verificar si puede copiar
        if (! $user->canCopyPrompt($this->prompt->id)) {
            $this->dispatch('show-limit-message');

            return;
        }

        // Registrar el acceso (copia)
        if (! $user->hasAlreadyCopiedPrompt($this->prompt->id)) {
            PromptAccess::record($user->id, $this->prompt->id, 'copy');
            $this->remainingPrompts = $user->getRemainingPrompts();
        }

        // Incrementar contador global del prompt
        $this->prompt->increment('usage_count');
        $this->prompt->refresh();
    }

    public function toggleLike()
    {
        if ($this->isLiked) {
            $this->prompt->decrement('likes');
            $this->likes--;
            $this->isLiked = false;
            session()->forget('liked_prompt_'.$this->prompt->id);
        } else {
            $this->prompt->increment('likes');
            $this->likes++;
            $this->isLiked = true;
            session()->put('liked_prompt_'.$this->prompt->id, true);
        }
    }

    public function addToCart()
    {
        $cart = session('cart', []);
        $key = 'prompt_'.$this->prompt->id;

        $cart[$key] = [
            'type' => 'prompt',
            'id' => $this->prompt->id,
        ];

        session(['cart' => $cart]);

        $this->dispatch('cart-updated', count: count($cart));
        session()->flash('message', 'Prompt añadido al carrito');
    }

    public function getCommentsProperty()
    {
        return $this->prompt->comments()
            ->root()
            ->approved()
            ->withoutReviews()
            ->with([
                'user',
                'replies' => fn ($query) => $query->approved()->with('user')->latest(),
            ])
            ->latest()
            ->get();
    }

    public function saveComment()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $this->validate([
            'newComment' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'newComment.required' => 'Escribe un comentario antes de publicarlo.',
            'newComment.min' => 'El comentario debe tener al menos 3 caracteres.',
            'newComment.max' => 'El comentario no puede superar los 1000 caracteres.',
        ]);

        $status = Comment::moderationStatusFor($this->newComment);

        $this->prompt->comments()->create([
            'user_id' => Auth::id(),
            'content' => trim($this->newComment),
            'status' => $status,
        ]);

        $this->newComment = '';

        session()->flash(
            'comment_message',
            $status === Comment::STATUS_PENDING
                ? 'Tu comentario quedó en revisión por moderación.'
                : 'Comentario publicado con éxito.'
        );

        return null;
    }

    public function render(): View
    {
        return view('livewire.prompts.show')
            ->extends('layouts.app', [
                'title' => $this->prompt->title,
                'description' => Str::limit(strip_tags($this->prompt->description), 150),
                'image' => $this->prompt->image_url,
            ])
            ->section('content');
    }
}
