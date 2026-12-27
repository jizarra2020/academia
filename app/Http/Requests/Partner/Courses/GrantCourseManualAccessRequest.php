<?php

namespace App\Http\Requests\Partner\Courses;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;

class GrantCourseManualAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = $this->route('course');

        return $course instanceof Course && (int) $course->user_id === (int) $this->user()?->id;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'send_notification' => $this->boolean('send_notification'),
        ]);
    }

    public function rules(): array
    {
        return [
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'distinct'],
            'send_notification' => ['required', 'boolean'],
            'email_subject' => ['nullable', 'string', 'max:255'],
            'email_message' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_ids.required' => 'Selecciona al menos un estudiante antes de conceder acceso.',
            'user_ids.min' => 'Selecciona al menos un estudiante antes de conceder acceso.',
            'user_ids.*.integer' => 'Uno de los usuarios seleccionados no es válido.',
            'user_ids.*.distinct' => 'No puedes enviar el mismo usuario más de una vez.',
            'email_subject.max' => 'El asunto no puede superar los 255 caracteres.',
            'email_message.max' => 'El mensaje personalizado no puede superar los 5000 caracteres.',
        ];
    }
}
