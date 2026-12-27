<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Comments\ReplyToCommentRequest;
use App\Http\Requests\Admin\Comments\UpdateCommentSettingsRequest;
use App\Http\Requests\Admin\Comments\UpdateCommentStatusRequest;
use App\Models\Comment;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $mode = in_array($request->string('mode')->toString(), ['comments', 'reviews'], true)
            ? $request->string('mode')->toString()
            : 'comments';
        $type = $request->string('type')->toString();
        $status = $request->string('status')->toString();
        $search = trim($request->string('search')->toString());

        $commentsQuery = Comment::query()
            ->with(['user', 'commentable', 'replies.user'])
            ->root()
            ->latest();

        if ($mode === 'reviews') {
            $commentsQuery->withReviews();
        } else {
            $commentsQuery->withoutReviews();
        }

        if (in_array($status, [
            Comment::STATUS_PENDING,
            Comment::STATUS_APPROVED,
            Comment::STATUS_REJECTED,
        ], true)) {
            $commentsQuery->where('status', $status);
        }

        if (in_array($type, ['course', 'blog', 'service', 'prompt', 'resource'], true)) {
            $commentsQuery->ofType($type);
        }

        if ($search !== '') {
            $commentsQuery->where(function ($query) use ($search) {
                $query->where('content', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        $comments = $commentsQuery->paginate(12)->withQueryString();

        $statsQuery = Comment::query()->root();

        $stats = [
            'comments' => (clone $statsQuery)->withoutReviews()->count(),
            'reviews' => (clone $statsQuery)->withReviews()->count(),
            'pending' => (clone $statsQuery)->pending()->count(),
            'average_rating' => round((float) ((clone $statsQuery)->approved()->withReviews()->avg('rating') ?? 0), 1),
        ];

        return view('admin.comments.index', [
            'comments' => $comments,
            'mode' => $mode,
            'stats' => $stats,
            'filters' => [
                'type' => $type,
                'status' => $status,
                'search' => $search,
            ],
            'blockedWords' => (string) Setting::get('comments_blocked_words', ''),
        ]);
    }

    public function updateStatus(UpdateCommentStatusRequest $request, Comment $comment): RedirectResponse
    {
        $comment->update($request->validated());

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function reply(ReplyToCommentRequest $request, Comment $comment): RedirectResponse
    {
        Comment::create([
            'user_id' => $request->user()->id,
            'commentable_type' => $comment->commentable_type,
            'commentable_id' => $comment->commentable_id,
            'content' => $request->validated('content'),
            'parent_id' => $comment->id,
            'status' => Comment::STATUS_APPROVED,
        ]);

        if ($comment->status === Comment::STATUS_PENDING) {
            $comment->update(['status' => Comment::STATUS_APPROVED]);
        }

        return back()->with('success', 'Respuesta enviada correctamente.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comentario eliminado correctamente.');
    }

    public function updateSettings(UpdateCommentSettingsRequest $request): RedirectResponse
    {
        Setting::set(
            'comments_blocked_words',
            $request->validated('comments_blocked_words', ''),
            'community',
            'textarea'
        );

        return back()->with('success', 'Palabras bloqueadas actualizadas correctamente.');
    }
}
