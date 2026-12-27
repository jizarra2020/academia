<?php

namespace App\Livewire\Profile;

use App\Models\Conversation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Show extends Component
{
    public $user;

    public $profile;

    public $activeTab = 'cursos';

    public $isFollowing = false;

    public $showMsgModal = false;

    public $messageText = '';

    public $successMessage = '';

    public function mount($user = null)
    {
        // Si no se proporciona usuario, mostrar el perfil del usuario autenticado
        if (! $user) {
            if (auth()->check()) {
                $this->user = auth()->user();
            } else {
                abort(404);
            }
        } else {
            // Buscar usuario por username o ID
            if (is_numeric($user)) {
                $this->user = User::find($user);

                // Si el usuario tiene username, redirigir a la URL con username
                if ($this->user && $this->user->username) {
                    return redirect()->route('profile.show', $this->user->username, 301);
                }
            } else {
                $this->user = User::where('username', $user)->first();
            }

            if (! $this->user) {
                abort(404);
            }
        }

        $this->profile = $this->user->partnerProfile;

        // Verificar si es el perfil propio
        $isOwnProfile = auth()->check() && auth()->id() === $this->user->id;

        // Si no es el perfil propio, verificar que sea público
        if (! $isOwnProfile) {
            if (! $this->profile || ! $this->profile->is_public) {
                abort(404);
            }
        }

        // Verificar si el usuario actual sigue a este perfil
        if (auth()->check()) {
            $this->isFollowing = auth()->user()->isFollowing($this->user);
        }
    }

    public function toggleFollow()
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }
        $currentUser = auth()->user();
        if ($currentUser->id === $this->user->id) {
            return;
        }
        if ($this->isFollowing) {
            $currentUser->following()->detach($this->user->id);
            $this->isFollowing = false;
        } else {
            $currentUser->following()->attach($this->user->id);
            $this->isFollowing = true;
        }
    }

    public function openMessageModal()
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }
        $this->showMsgModal = true;
    }

    public function closeMessageModal()
    {
        $this->showMsgModal = false;
        $this->messageText = '';
        $this->successMessage = '';
    }

    public function sendMessage()
    {
        $this->validate([
            'messageText' => 'required|string|min:2|max:1000',
        ]);
        $currentUser = auth()->user();
        $conversation = Conversation::where(function ($q) use ($currentUser) {
            $q->where('student_id', $currentUser->id)->where('partner_id', $this->user->id);
        })->orWhere(function ($q) use ($currentUser) {
            $q->where('partner_id', $currentUser->id)->where('student_id', $this->user->id);
        })->first();
        if (! $conversation) {
            $conversation = Conversation::create([
                'student_id' => $currentUser->id,
                'partner_id' => $this->user->id,
                'last_message_at' => now(),
            ]);
        }
        $message = $conversation->messages()->create([
            'sender_id' => $currentUser->id,
            'message' => $this->messageText,
            'is_read' => false,
        ]);
        $conversation->update([
            'last_message_at' => now(),
            'last_message_id' => $message->id,
        ]);
        $this->successMessage = '¡Mensaje enviado correctamente!';
        $this->messageText = '';
        $this->dispatch('close-msg-modal');
    }

    public function getBannerUrlProperty()
    {
        $path = $this->profile?->banner_path;
        if (! $path) {
            return 'https://images.unsplash.com/photo-1557683316-973673baf926?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80';
        }

        return $this->getAssetUrl($path);
    }

    public function getAvatarUrlProperty()
    {
        if ($this->user->profile_photo_path) {
            return $this->getAssetUrl($this->user->profile_photo_path);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->user->name).'&background=334155&color=fff';
    }

    protected function getAssetUrl($path)
    {
        if (! $path) {
            return null;
        }
        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');
            if (empty($pullZone)) {
                return Storage::disk('bunny')->url($path);
            }

            return $pullZone.'/'.ltrim($path, '/');
        }

        return asset('storage/'.$path);
    }

    public function getCoursesProperty()
    {
        return $this->user->courses()->where('status', 'published')->get();
    }

    public function getServicesProperty()
    {
        return $this->user->services()->where('status', 'public')->get();
    }

    public function getResourcesProperty()
    {
        return $this->user->resources()->where('status', 'active')->get();
    }

    public function getPromptsProperty()
    {
        return $this->user->prompts()->whereIn('status', ['published', 'active'])->get();
    }

    public function getPostsProperty()
    {
        return $this->user->posts()->where('status', 'published')->get();
    }

    public function getPlatformAchievementsProperty()
    {
        return $this->user->achievements()->orderBy('user_achievements.awarded_at', 'desc')->get();
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.profile.show', [
            'courses' => $this->courses,
            'services' => $this->services,
            'resources' => $this->resources,
            'prompts' => $this->prompts,
            'posts' => $this->posts,
            'platformAchievements' => $this->platformAchievements,
        ])->extends('layouts.app')->section('content');
    }
}
