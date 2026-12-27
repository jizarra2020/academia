<?php

namespace App\Livewire\Partner;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Comments extends Component
{
    use WithPagination;

    public $filterType = 'all';

    public $search = '';

    public $replyModalOpen = false;

    public $replyingTo = null;

    public $replyText = '';

    protected $queryString = ['filterType', 'search'];

    public function mount()
    {
        //
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterType()
    {
        $this->resetPage();
    }

    public function filterBy($type)
    {
        $this->filterType = $type;
    }

    public function openReplyModal($commentId)
    {
        $this->replyingTo = Comment::with('user')->find($commentId);
        $this->replyModalOpen = true;
        $this->replyText = '';
    }

    public function closeReplyModal()
    {
        $this->replyModalOpen = false;
        $this->replyingTo = null;
        $this->replyText = '';
    }

    public function sendReply()
    {
        $this->validate([
            'replyText' => 'required|string|max:5000',
        ]);

        if (! $this->replyingTo) {
            return;
        }

        // Create reply comment
        Comment::create([
            'user_id' => Auth::id(),
            'commentable_type' => $this->replyingTo->commentable_type,
            'commentable_id' => $this->replyingTo->commentable_id,
            'content' => $this->replyText,
            'parent_id' => $this->replyingTo->id,
            'status' => 'approved', // Partner replies are auto-approved
        ]);

        // Auto-approve the original comment if it was pending
        if ($this->replyingTo->status === 'pending') {
            $this->replyingTo->update(['status' => 'approved']);
        }

        $this->closeReplyModal();
        $this->dispatch('comment-replied');
        session()->flash('message', 'Respuesta enviada correctamente');
    }

    public function approveComment($commentId)
    {
        $comment = Comment::find($commentId);

        if ($comment) {
            $comment->update(['status' => 'approved']);
            session()->flash('message', 'Comentario aprobado');
        }
    }

    public function deleteComment($commentId)
    {
        $comment = Comment::find($commentId);

        if ($comment) {
            $comment->delete();
            session()->flash('message', 'Comentario eliminado');
        }
    }

    public function getCommentsProperty()
    {
        $query = Comment::with(['user', 'commentable', 'replies.user'])
            ->parents() // Only parent comments, not replies
            ->whereHas('commentable', function ($q) {
                // Only show comments on partner's own content
                $q->where('user_id', Auth::id());
            })
            ->latest();

        // Filter by type
        if ($this->filterType !== 'all') {
            $query->ofType($this->filterType);
        }

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('content', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        return $query->paginate(10);
    }

    public function getStatsProperty()
    {
        $baseQuery = Comment::parents()
            ->whereHas('commentable', function ($q) {
                $q->where('user_id', Auth::id());
            });

        return [
            'total' => $baseQuery->count(),
            'unanswered' => $baseQuery->whereDoesntHave('replies')->count(),
            'average_rating' => $baseQuery->whereNotNull('rating')->avg('rating') ?? 0,
        ];
    }

    public function render()
    {
        return view('livewire.partner.comments', [
            'comments' => $this->comments,
            'stats' => $this->stats,
        ]);
    }
}
