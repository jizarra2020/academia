<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Services\BunnyStreamService;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    protected $bunnyStream;

    protected FileUploadService $fileUpload;

    public function __construct(BunnyStreamService $bunnyStream, FileUploadService $fileUpload)
    {
        $this->bunnyStream = $bunnyStream;
        $this->fileUpload = $fileUpload;
    }

    /**
     * Show form to edit the course.
     */
    public function edit(Course $course)
    {
        // Admins can edit any course, partners can only edit their own
        $authId = Auth::id();
        $courseUserId = $course->user_id;

        if ($courseUserId != $authId && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            // Log the mismatch for debugging in production if needed
            // \Log::warning("Access denied for course edit. Auth ID: $authId, Course User ID: $courseUserId");
            abort(403, 'No tienes permiso para editar este curso. (ID Mismatch: '.$authId.' vs '.$courseUserId.')');
        }
        $course->load([
            'modules.lessons',
            'category',
            'enrollments' => fn ($query) => $query->with('sponsor')->orderByPivot('enrolled_at', 'desc'),
            'manualAccessStudents' => fn ($query) => $query->orderByPivot('manual_granted_at', 'desc'),
        ]);
        $categories = CourseCategory::whereNull('parent_id')->with('children')->get();

        return view('partner.courses.edit', compact('course', 'categories'));
    }

    public function checkSlug(Request $request, Course $course)
    {
        if ($course->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        if ($course->slug_locked_at) {
            return response()->json([
                'success' => true,
                'slug' => $course->slug,
                'available' => false,
                'message' => 'Si deseas forzar el cambio de url comunicate con el adminitrador.',
            ]);
        }

        $normalizedSlug = $this->normalizeSlug((string) $request->query('slug', ''));

        if ($normalizedSlug === '') {
            return response()->json([
                'success' => true,
                'slug' => '',
                'available' => false,
                'message' => 'Escribe una URL para comprobar su disponibilidad.',
            ]);
        }

        $isAvailable = ! Course::query()
            ->where('slug', $normalizedSlug)
            ->where('id', '!=', $course->id)
            ->exists();

        return response()->json([
            'success' => true,
            'slug' => $normalizedSlug,
            'available' => $isAvailable,
            'message' => $isAvailable ? 'URL disponible' : 'URL ya en uso',
        ]);
    }

    /**
     * Update the course.
     */
    public function update(Request $request, Course $course)
    {
        // Admins can edit any course, partners can only edit their own
        $authId = Auth::id();
        $courseUserId = $course->user_id;

        if ($courseUserId != $authId && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            abort(403, 'No tienes permiso para actualizar este curso. (ID Mismatch: '.$authId.' vs '.$courseUserId.')');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'category_id' => 'required|exists:course_categories,id',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'language' => 'nullable|string|max:100',
            'learning_points' => 'nullable|array',
            'learning_points.*' => 'string|max:255',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|max:255',
            'includes' => 'nullable|array',
            'includes.*' => 'string|max:255',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'required_with:faqs|string|max:255',
            'faqs.*.answer' => 'required_with:faqs|string',
            'price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'pricing_type' => 'in:one-time,subscription,plans',
            'include_in_vip' => 'boolean',
            'subscription_monthly' => 'nullable|numeric|min:0',
            'subscription_quarterly' => 'nullable|numeric|min:0',
            'subscription_yearly' => 'nullable|numeric|min:0',
            'plans' => 'nullable|array',
            'plans.*.name' => 'required_with:plans|string|max:100',
            'plans.*.price' => 'required_with:plans|numeric|min:0',
            'plans.*.is_main' => 'boolean',
            'is_free' => 'boolean',
            'is_vip' => 'boolean',
            'has_certificate' => 'boolean',
            'community_link' => 'nullable|url|max:500',
            'status' => 'in:draft,pending,closed',
            'promo_video_url' => 'nullable|url|max:500',
        ]);

        if (! $course->slug_locked_at && $request->has('slug')) {
            $validated['slug'] = Course::generateSlug(
                trim((string) $request->input('slug')) !== '' ? (string) $request->input('slug') : ($validated['title'] ?? $course->title),
                $course->id
            );
        } elseif (! $course->slug_locked_at && isset($validated['title']) && $validated['title'] !== $course->title) {
            $validated['slug'] = Course::generateSlug($validated['title'], $course->id);
        }

        if (isset($validated['learning_points'])) {
            $validated['learning_points'] = array_values(array_filter($validated['learning_points']));
        }
        if (isset($validated['requirements'])) {
            $validated['requirements'] = array_values(array_filter($validated['requirements']));
        }
        if (isset($validated['includes'])) {
            $validated['includes'] = array_values(array_filter($validated['includes']));
        }
        if (isset($validated['faqs'])) {
            $validated['faqs'] = array_values(array_filter($validated['faqs'], function ($faq) {
                return ! empty($faq['question']) && ! empty($faq['answer']);
            }));
        }
        if (isset($validated['plans'])) {
            $validated['plans'] = array_values(array_filter($validated['plans'], function ($plan) {
                return ! empty($plan['name']) && isset($plan['price']);
            }));
            $hasMain = false;
            foreach ($validated['plans'] as &$plan) {
                $plan['is_main'] = (bool) ($plan['is_main'] ?? false);
                if ($plan['is_main'] && $hasMain) {
                    $plan['is_main'] = false;
                } elseif ($plan['is_main']) {
                    $hasMain = true;
                }
                $plan['price'] = floatval($plan['price']);
            }
        }
        $validated['is_free'] = $request->boolean('is_free');
        $validated['is_vip'] = $request->boolean('is_vip');
        $validated['include_in_vip'] = $request->boolean('include_in_vip');
        $validated['has_certificate'] = $request->boolean('has_certificate');
        $validated['community_link'] = $request->input('community_link') ?: null;
        if ($request->has('submit_for_review')) {
            $validated['status'] = 'pending';
        } elseif ($request->has('publish_now')) {
            if (Auth::user()->auto_publish) {
                $validated['status'] = 'published';
            } else {
                $validated['status'] = 'pending';
            }
        }

        $shouldLockSlug = $course->slug_locked_at !== null
            || $course->status === 'published'
            || (($validated['status'] ?? null) === 'published');

        try {
            $course->update($validated);

            if ($shouldLockSlug && ! $course->slug_locked_at) {
                $course->update(['slug_locked_at' => now()]);
            }

            if ($request->ajax() || $request->wantsJson()) {
                $freshCourse = $course->fresh();

                return response()->json([
                    'success' => true,
                    'message' => 'Curso actualizado correctamente.',
                    'slug' => $freshCourse->slug,
                    'edit_url' => route('partner.courses.edit', $freshCourse->slug),
                    'preview_url' => route('courses.show', $freshCourse->slug),
                    'course' => [
                        'slug' => $freshCourse->slug,
                        'slug_locked_at' => $freshCourse->slug_locked_at,
                    ],
                ]);
            }

            return redirect()->back()->with('success', 'Curso actualizado correctamente.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar el curso: '.$e->getMessage(),
                ], 500);
            }

            return redirect()->back()->with('error', 'Error al actualizar el curso: '.$e->getMessage());
        }
    }

    /**
     * Upload course thumbnail (AJAX).
     */
    public function uploadThumbnail(Request $request, Course $course)
    {
        // Admins can edit any course, partners can only edit their own
        if ($course->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        $allowedImageTypes = $this->fileUpload->getAllowedImageTypes();
        $maxImageSize = $this->fileUpload->getMaxImageSize();
        $request->validate([
            'thumbnail' => 'required|mimes:'.$allowedImageTypes.'|max:'.$maxImageSize,
        ], [
            'thumbnail.mimes' => 'La imagen debe ser de tipo: '.$allowedImageTypes.'.',
            'thumbnail.max' => 'La imagen no debe pesar más de '.($maxImageSize / 1024).'MB.',
        ]);
        $path = $this->fileUpload->replace($request->file('thumbnail'), 'courses/thumbnails', $course->thumbnail);
        $course->thumbnail = $path;
        $course->save();

        return response()->json([
            'success' => true,
            'thumbnail_url' => $course->thumbnail_url,
            'message' => 'Portada actualizada correctamente.',
        ]);
    }

    /**
     * Create promo video entry in Bunny Stream (returns TUS credentials).
     * Uses course collection for organization and deletes old promo video if replacing.
     */
    public function createPromoVideo(Request $request, Course $course)
    {
        // Admins can edit any course, partners can only edit their own
        if ($course->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        $oldVideoId = $course->promo_video_path;
        try {
            $data = $this->bunnyStream->createPromoVideoForCourse($course, $oldVideoId);
            if ($data) {
                return response()->json($data);
            }

            return response()->json(['error' => 'Error al crear el video'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Save promo video ID after upload completes.
     */
    public function savePromoVideo(Request $request, Course $course)
    {
        // Admins can edit any course, partners can only edit their own
        if ($course->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        $validated = $request->validate([
            'video_id' => 'required|string',
            'library_id' => 'required|string',
        ]);
        $course->promo_video_url = $this->bunnyStream->getEmbedUrl($validated['video_id']);
        $course->promo_video_path = $validated['video_id'];
        $course->save();

        return response()->json([
            'success' => true,
            'video_url' => $course->promo_video_url,
            'message' => 'Video guardado correctamente.',
        ]);
    }

    /**
     * Delete the course and its Bunny Stream collection with all videos.
     */
    public function destroy(Course $course)
    {
        // Admins can edit any course, partners can only edit their own
        if ($course->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            abort(403, 'No tienes permiso para eliminar este curso.');
        }
        $this->bunnyStream->deleteCourseCollection($course);
        $course->delete();

        return redirect()->route('partner.courses.index')
            ->with('success', 'Curso eliminado correctamente.');
    }

    /**
     * Upload a resource file for lessons (AJAX).
     */
    public function uploadResource(Request $request, Course $course)
    {
        // Admins can edit any course, partners can only edit their own
        if ($course->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        $maxFileSize = $this->fileUpload->getMaxFileSize();
        $request->validate([
            'file' => 'required|file|max:'.$maxFileSize,
        ], [
            'file.max' => 'El archivo no debe pesar más de '.($maxFileSize / 1024).'MB.',
        ]);
        try {
            $path = $this->fileUpload->upload($request->file('file'), 'courses/resources');
            $url = $this->fileUpload->getUrl($path);
            $originalName = pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME);

            return response()->json([
                'success' => true,
                'name' => $originalName,
                'url' => $url,
                'message' => 'Archivo subido correctamente.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al subir el archivo: '.$e->getMessage(),
            ], 500);
        }
    }

    private function normalizeSlug(string $value): string
    {
        $transliteration = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'ñ' => 'n', 'Ñ' => 'n', 'ü' => 'u', 'Ü' => 'u',
        ];

        return Str::slug(strtr($value, $transliteration));
    }
}
