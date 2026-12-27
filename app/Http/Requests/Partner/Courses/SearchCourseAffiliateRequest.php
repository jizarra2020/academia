<?php

namespace App\Http\Requests\Partner\Courses;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;

class SearchCourseAffiliateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = $this->route('course');

        return $course instanceof Course && (int) $course->user_id === (int) $this->user()?->id;
    }

    public function rules(): array
    {
        return [
            'email' => ['nullable', 'string', 'min:2', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.min' => 'Escribe al menos 2 caracteres para buscar afiliados.',
            'email.max' => 'La búsqueda no puede superar los 255 caracteres.',
        ];
    }
}
