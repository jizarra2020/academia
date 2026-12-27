<?php

namespace App\Livewire\Cursos\Player;

use App\Models\Comment;
use App\Models\CourseLesson;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class LessonComments extends Component
{
    use WithFileUploads;

    public CourseLesson $lesson;

    public string $content = '';

    public string $replyContent = '';

    public ?int $replyingTo = null;

    // Uploads
    public $image;

    public function mount(CourseLesson $lesson)
    {
        $this->lesson = $lesson;
    }

    public function postComment()
    {
        $this->validate([
            'content' => 'required|string|min:3',
        ]);

        if (! Auth::check()) {
            return;
        }

        $status = Comment::moderationStatusFor($this->content);

        $comment = new Comment([
            'user_id' => Auth::id(),
            'content' => $this->content,
            'status' => $status,
        ]);

        $this->lesson->comments()->save($comment);

        $this->content = '';
        $this->dispatch('comment-posted');
    }

    public function replyTo($commentId)
    {
        $this->replyingTo = $commentId;
        $this->replyContent = '';
        $this->dispatch('focus-reply-editor', commentId: $commentId);
    }

    public function postReply()
    {
        $this->validate([
            'replyContent' => 'required|string|min:3',
            'replyingTo' => 'required|exists:comments,id',
        ]);

        if (! Auth::check()) {
            return;
        }

        $status = Comment::moderationStatusFor($this->replyContent);

        $reply = new Comment([
            'user_id' => Auth::id(),
            'content' => $this->replyContent,
            'status' => $status,
            'parent_id' => $this->replyingTo,
        ]);

        $this->lesson->comments()->save($reply);

        $this->replyContent = '';
        $this->replyingTo = null;
    }

    public function toggleLike($commentId)
    {
        if (! Auth::check()) {
            return;
        }

        $comment = Comment::find($commentId);
        if (! $comment) {
            return;
        }

        if ($comment->isLikedBy(Auth::user())) {
            $comment->likes()->where('user_id', Auth::id())->delete();
        } else {
            $comment->likes()->create([
                'user_id' => Auth::id(),
            ]);
        }
    }

    public function uploadImage(FileUploadService $uploadService)
    {
        $this->validate([
            'image' => 'required|image|max:'.$uploadService->getMaxImageSize(),
        ]);

        $path = $uploadService->upload($this->image, 'comments/images');
        $url = $uploadService->getUrl($path);

        $this->image = null;

        $this->dispatch('image-uploaded', url: $url);
    }

    public function render()
    {
        $comments = $this->lesson->comments()
            ->with(['user', 'likes', 'replies' => function ($query) {
                $query->with(['user', 'likes'])->where('status', Comment::STATUS_APPROVED);
            }])
            ->whereNull('parent_id')
            ->where('status', Comment::STATUS_APPROVED)
            ->latest()
            ->get();

        return view('livewire.cursos.player.lesson-comments', [
            'comments' => $comments,
        ]);
    }
}
