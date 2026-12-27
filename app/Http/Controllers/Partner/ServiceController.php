<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceImage;
use App\Models\Setting;
use App\Services\BunnyStreamService;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ServiceController extends Controller
{
    protected FileUploadService $fileUpload;

    protected BunnyStreamService $bunnyStream;

    public function __construct(FileUploadService $fileUpload, BunnyStreamService $bunnyStream)
    {
        $this->fileUpload = $fileUpload;
        $this->bunnyStream = $bunnyStream;
    }

    /**
     * Display listing of user's services.
     */
    public function index()
    {
        $services = Service::where('user_id', Auth::id())
            ->with('category')
            ->latest()
            ->paginate(12);

        // Load categories with their children to distinguish parents from subcategories
        $categories = ServiceCategory::with('children')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('partner.services.index', compact('services', 'categories'));
    }

    /**
     * Store a new service (from modal).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:service_categories,id',
        ]);

        $service = Service::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateSlug($validated['title']),
            'description' => '',
            'status' => 'draft',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Servicio creado correctamente.',
                'service' => $service->load('category'),
                'edit_url' => route('partner.services.edit', $service->slug),
            ]);
        }

        return redirect()->route('partner.services.edit', $service->slug)
            ->with('success', 'Servicio creado. ¡Ahora completa los detalles!');
    }

    /**
     * Show edit form.
     */
    public function edit(Service $service)
    {
        if ($service->user_id != Auth::id()) {
            abort(403, 'No tienes permiso para editar este servicio.');
        }

        $categories = ServiceCategory::with('children')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();
        $courses = Course::query()
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get(['id', 'title', 'slug', 'status']);
        $service->load(['faqs', 'packages', 'images']);

        return view('partner.services.edit', compact('service', 'categories', 'courses'));
    }

    public function checkSlug(Request $request, Service $service)
    {
        if ($service->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        if ($service->slug_locked_at) {
            return response()->json([
                'success' => true,
                'slug' => $service->slug,
                'available' => false,
                'message' => 'Si deseas forzar el cambio, comunicate con el administrador.',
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

        $isAvailable = ! Service::query()
            ->where('slug', $normalizedSlug)
            ->where('id', '!=', $service->id)
            ->exists();

        return response()->json([
            'success' => true,
            'slug' => $normalizedSlug,
            'available' => $isAvailable,
            'message' => $isAvailable ? 'URL disponible' : 'URL ya en uso',
        ]);
    }

    /**
     * Update service.
     */
    public function update(Request $request, Service $service)
    {
        if ($service->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        try {
            $input = $request->all();
            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'slug' => 'nullable|string|max:255',
                'category_id' => 'sometimes|required|exists:service_categories,id',
                'description' => 'nullable|string',
                'status' => 'nullable|in:draft,public,hidden',
                'related_course_id' => [
                    'nullable',
                    'integer',
                    Rule::exists('courses', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())),
                ],
                'languages' => 'nullable|string|max:255',
                'includes' => 'nullable|array',
                'includes.*' => 'string|max:255',
                'promo_video_url' => 'nullable|url|max:500',
                'promo_video_path' => 'nullable|string|max:255',
                'demo_url' => 'nullable|url|max:500',
                'remove_promo_video' => 'nullable|boolean',
                'packages' => 'nullable|array',
                'packages.*.name' => 'required_with:packages|string|max:100',
                'packages.*.description' => 'nullable|string|max:255',
                'packages.*.price' => 'required_with:packages|numeric|min:0',
                'packages.*.billing_type' => 'nullable|in:one_time,recurring',
                'packages.*.billing_interval_unit' => 'nullable|in:day,month,year',
                'packages.*.billing_interval_count' => 'nullable|integer|min:1|max:3650',
                'packages.*.features' => 'nullable|array',
                'packages.*.is_featured' => 'nullable|boolean',
                'faqs' => 'nullable|array',
                'faqs.*.question' => 'required_with:faqs|string|max:500',
                'faqs.*.answer' => 'required_with:faqs|string|max:2000',
            ]);

            if (! $service->slug_locked_at && array_key_exists('slug', $input)) {
                $validated['slug'] = $this->generateSlug(
                    trim((string) ($input['slug'] ?? '')) !== '' ? $input['slug'] : ($validated['title'] ?? $service->title),
                    $service->id
                );
            } elseif (! $service->slug_locked_at && isset($validated['title']) && $validated['title'] !== $service->title) {
                $validated['slug'] = $this->generateSlug($validated['title'], $service->id);
            }

            // Handle packages separately
            $packages = $validated['packages'] ?? null;
            unset($validated['packages']);

            // Handle FAQs separately
            $faqs = $validated['faqs'] ?? null;
            unset($validated['faqs']);

            if (array_key_exists('demo_url', $input)) {
                $validated['demo_url'] = $validated['demo_url'] ?? null;
            }

            if ($request->hasFile('promo_video_file')) {
                $promoVideo = $this->storePromoVideo($request->file('promo_video_file'), $service);

                $validated['promo_video_url'] = $promoVideo['promo_video_url'];
                $validated['promo_video_path'] = $promoVideo['promo_video_path'];
            } elseif ($request->boolean('remove_promo_video')) {
                $this->deleteExistingPromoVideo($service);
                $validated['promo_video_url'] = null;
                $validated['promo_video_path'] = null;
            } elseif (array_key_exists('promo_video_path', $input)) {
                $incomingPromoVideoPath = $validated['promo_video_path'] ?? null;
                $incomingPromoVideoUrl = $validated['promo_video_url'] ?? null;

                if ($incomingPromoVideoPath !== $service->promo_video_path) {
                    $this->deleteExistingPromoVideo($service);
                }

                $validated['promo_video_path'] = $incomingPromoVideoPath ?: null;
                $validated['promo_video_url'] = $incomingPromoVideoUrl ?: null;
            } elseif (array_key_exists('promo_video_url', $input)) {
                $incomingPromoVideoUrl = $validated['promo_video_url'] ?? null;

                if ($incomingPromoVideoUrl !== $service->promo_video_url && $service->promo_video_path) {
                    $this->deleteExistingPromoVideo($service);
                    $validated['promo_video_path'] = null;
                }

                $validated['promo_video_url'] = $incomingPromoVideoUrl ?: null;
            }

            $shouldLockSlug = $service->slug_locked_at !== null
                || $service->status === 'public'
                || (($validated['status'] ?? null) === 'public');

            $service->update($validated);

            // Update Packages if provided
            if ($packages !== null) {
                $service->packages()->delete();
                foreach ($packages as $index => $pkg) {
                    if (! empty($pkg['name']) && isset($pkg['price'])) {
                        $billingType = ($pkg['billing_type'] ?? 'one_time') === 'recurring' ? 'recurring' : 'one_time';
                        $billingIntervalUnit = $billingType === 'recurring'
                            ? (($pkg['billing_interval_unit'] ?? 'month') ?: 'month')
                            : null;
                        $billingIntervalCount = $billingType === 'recurring'
                            ? max(1, (int) ($pkg['billing_interval_count'] ?? 1))
                            : null;

                        $service->packages()->create([
                            'name' => $pkg['name'],
                            'description' => $pkg['description'] ?? null,
                            'price' => $pkg['price'],
                            'billing_type' => $billingType,
                            'billing_interval_unit' => $billingIntervalUnit,
                            'billing_interval_count' => $billingIntervalCount,
                            'features' => $pkg['features'] ?? [],
                            'is_featured' => $pkg['is_featured'] ?? false,
                            'sort_order' => $index,
                        ]);
                    }
                }
            }

            // Update FAQs if provided
            if ($faqs !== null) {
                $service->faqs()->delete();
                foreach ($faqs as $index => $faq) {
                    if (! empty($faq['question']) && ! empty($faq['answer'])) {
                        $service->faqs()->create([
                            'question' => $faq['question'],
                            'answer' => $faq['answer'],
                            'sort_order' => $index,
                        ]);
                    }
                }
            }

            // Handle publish workflow based on user's auto_publish setting
            if ($request->has('publish_now')) {
                if (Auth::user()->auto_publish) {
                    $service->update(['status' => 'public']);
                    $shouldLockSlug = true;
                } else {
                    $service->update(['status' => 'pending']);
                }
            } elseif ($request->has('submit_for_review')) {
                $service->update(['status' => 'pending']);
            }

            if ($shouldLockSlug && ! $service->slug_locked_at) {
                $service->update(['slug_locked_at' => now()]);
            }

            if ($request->wantsJson() || $request->ajax()) {
                $freshService = $service->fresh()->load(['category', 'relatedCourse', 'faqs', 'packages', 'images']);

                return response()->json([
                    'success' => true,
                    'message' => 'Servicio actualizado correctamente.',
                    'service' => $freshService,
                    'promo_video_url_full' => $freshService->promo_video_url_full,
                    'edit_url' => route('partner.services.edit', $freshService->slug),
                ]);
            }

            return redirect()->back()->with('success', 'Servicio actualizado correctamente.');
        } catch (ValidationException $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => collect($e->errors())->flatten()->first() ?? 'Error de validación.',
                ], 422);
            }

            throw $e;
        } catch (\Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }

    protected function storePromoVideo(UploadedFile $file, Service $service): array
    {
        $allowedVideoTypes = Setting::get('allowed_video_types', 'mp4,mov,avi,wmv,ts');
        $maxVideoSize = $this->fileUpload->getMaxFileSize();

        request()->validate([
            'promo_video_file' => 'required|file|mimes:'.$allowedVideoTypes.'|max:'.$maxVideoSize,
        ], [
            'promo_video_file.mimes' => 'El video debe ser de tipo: '.$allowedVideoTypes.'.',
            'promo_video_file.max' => 'El video no debe pesar más de '.($maxVideoSize / 1024).'MB.',
        ]);

        if ($this->fileUpload->isBunnyActive()) {
            $extension = strtolower($file->getClientOriginalExtension());
            $tempName = Str::uuid().'.'.$extension;
            $tempPath = Storage::disk('local')->putFileAs('temp', $file, $tempName);
            $fullTempPath = Storage::disk('local')->path($tempPath);

            $uploadedVideo = $this->bunnyStream->uploadVideo($fullTempPath, $service->title.' - Video Promocional');

            Storage::disk('local')->delete($tempPath);

            if (! $uploadedVideo) {
                throw new \RuntimeException('No se pudo subir el video a Bunny Stream.');
            }

            $this->deleteExistingPromoVideo($service);

            return [
                'promo_video_url' => $uploadedVideo['embed_url'],
                'promo_video_path' => $uploadedVideo['video_id'],
            ];
        }

        $newPath = $this->fileUpload->upload($file, 'services/videos', false);

        $this->deleteExistingPromoVideo($service);

        return [
            'promo_video_url' => null,
            'promo_video_path' => $newPath,
        ];
    }

    protected function deleteExistingPromoVideo(Service $service): void
    {
        if (! $service->promo_video_path) {
            return;
        }

        if ($this->isBunnyStreamPromoVideo($service)) {
            $this->bunnyStream->deleteVideo($service->promo_video_path);

            return;
        }

        $this->fileUpload->delete($service->promo_video_path);
    }

    protected function isBunnyStreamPromoVideo(Service $service): bool
    {
        return str_contains((string) $service->promo_video_url, 'iframe.mediadelivery.net');
    }

    /**
     * Upload service image.
     */
    public function uploadImage(Request $request, Service $service)
    {
        if ($service->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        try {
            $allowedTypes = $this->fileUpload->getAllowedImageTypes();
            $maxSize = $this->fileUpload->getMaxImageSize();

            $request->validate([
                'image' => "required|file|mimes:{$allowedTypes}|max:{$maxSize}",
            ]);

            if ($request->input('type') === 'gallery') {
                $path = $this->fileUpload->upload($request->file('image'), 'services/gallery');
                $image = $service->images()->create([
                    'image_path' => $path,
                ]);

                return response()->json([
                    'success' => true,
                    'image_id' => $image->id,
                    'image_url' => $image->image_url,
                    'message' => 'Imagen añadida a la galería.',
                ]);
            }

            $path = $this->fileUpload->replace(
                $request->file('image'),
                'services/images',
                $service->image_path
            );

            $service->update(['image_path' => $path]);

            return response()->json([
                'success' => true,
                'image_url' => $this->fileUpload->getUrl($path),
                'message' => 'Imagen actualizada correctamente.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->errors()['image'][0] ?? 'Error de validación',
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteImage(Service $service, ServiceImage $image)
    {
        if ($service->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        if ($image->service_id != $service->id) {
            return response()->json(['success' => false, 'error' => 'Imagen no encontrada'], 404);
        }

        try {
            $this->fileUpload->delete($image->image_path);
            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Imagen eliminada de la galería.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a service.
     */
    public function destroy(Service $service)
    {
        if ($service->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        // Delete image if exists
        if ($service->image_path) {
            $this->fileUpload->delete($service->image_path);
        }

        foreach ($service->images as $image) {
            $this->fileUpload->delete($image->image_path);
        }

        $service->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Servicio eliminado correctamente.',
            ]);
        }

        return redirect()->route('partner.services.index')
            ->with('success', 'Servicio eliminado correctamente.');
    }

    /**
     * Create promo video entry in Bunny Stream (returns TUS credentials).
     */
    public function createPromoVideo(Request $request, Service $service)
    {
        if ($service->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $oldVideoId = $service->promo_video_path;

        try {
            $data = $this->bunnyStream->createPromoVideoForService($service, $oldVideoId);
            if ($data) {
                return response()->json($data);
            }

            return response()->json(['error' => 'Error al crear el video'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Generate unique slug.
     */
    private function generateSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = $this->normalizeSlug($title);

        $slug = $baseSlug;
        $counter = 1;

        $query = Service::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
            $query = Service::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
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
