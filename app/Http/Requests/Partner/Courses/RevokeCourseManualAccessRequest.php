<?php

namespace App\Http\Requests\Partner\Courses;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;

class RevokeCourseManualAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = $this->route('course');

        return $course instanceof Course && (int) $course->user_id === (int) $this->user()?->id;
    }

    public function rules(): array
    {
        return [];
    }
}
