<?php

namespace App\Http\Requests\Admin\Comments;

use Illuminate\Foundation\Http\FormRequest;

class ReplyToCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'min:3', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Escribe una respuesta antes de enviarla.',
            'content.min' => 'La respuesta debe tener al menos 3 caracteres.',
            'content.max' => 'La respuesta no puede superar los 5000 caracteres.',
        ];
    }
}
