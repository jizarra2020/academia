<?php

namespace App\Http\Requests\Admin\Comments;

use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:'.implode(',', [
                Comment::STATUS_PENDING,
                Comment::STATUS_APPROVED,
                Comment::STATUS_REJECTED,
            ])],
        ];
    }
}
