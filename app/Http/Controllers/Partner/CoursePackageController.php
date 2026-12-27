<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CoursePackage;
use App\Services\BunnyStreamService;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoursePackageController extends Controller
{
    public function __construct(
        protected FileUploadService $fileUpload,
        protected BunnyStreamService $bunnyStream
    ) {}

    /**
     * Display partner's packages list.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = CoursePackage::byUser($user->id)->withCount('courses')->latest();

        $statusFilter = $request->get('status');
        if ($statusFilter && in_array($statusFilter, ['published', 'pending', 'draft', 'rejected'])) {
            $query->byStatus($statusFilter);
        }

        $packages = $query->get();

        $counts = [
            'all' => CoursePackage::byUser($user->id)->count(),
            'published' => CoursePackage::byUser($user->id)->byStatus('published')->count(),
            'draft' => CoursePackage::byUser($user->id)->byStatus('draft')->count(),
            'pending' => CoursePackage::byUser($user->id)->byStatus('pending')->count(),
            'rejected' => CoursePackage::byUser($user->id)->byStatus('rejected')->count(),
        ];

        // Partner's published courses to add to packages
        $availableCourses = Course::byUser($user->id)
            ->whereIn('status', ['published', 'draft'])
            ->orderBy('title')
            ->get(['id', 'title', 'thumbnail', 'status', 'pricing_type', 'price', 'sale_price', 'plans']);

        return view('partner.packages.index', compact('packages', 'counts', 'availableCourses', 'statusFilter'));
    }

    /**
     * Store a new package.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $package = CoursePackage::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'status' => 'draft',
            'price' => 0,
        ]);

        return redirect()->route('partner.packages.edit', $package->slug)
            ->with('success', '¡Paquete creado! Ahora puedes agregar cursos y configurar el precio.');
    }

    /**
     * Show form to edit the package.
     */
    public function edit(CoursePackage $package)
    {
        $this->authorizePackage($package);

        $package->load('courses');

        $availableCourses = Course::byUser(Auth::id())
            ->orderBy('title')
            ->get(['id', 'title', 'thumbnail', 'status', 'pricing_type', 'price', 'sale_price', 'plans']);

        $categories = CourseCategory::orderBy('name')->get();

        return view('partner.packages.edit', compact('package', 'availableCourses', 'categories'));
    }

    /**
     * Update the package.
     */
    public function update(Request $request, CoursePackage $package)
    {
        $this->authorizePackage($package);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:course_categories,id',
            'duration' => 'nullable|string|max:50',
            'level' => 'nullable|string|max:50',
            'language' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'community_link' => 'nullable|url|max:255',
            'pricing_type' => 'required|in:one-time,subscription',
            'price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'subscription_monthly' => 'nullable|numeric|min:0',
            'subscription_quarterly' => 'nullable|numeric|min:0',
            'subscription_yearly' => 'nullable|numeric|min:0',
            'include_in_vip' => 'nullable|boolean',
            'is_vip' => 'nullable|boolean',
            'is_free' => 'nullable|boolean',
            'status' => 'nullable|in:draft,pending',
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'exists:courses,id',
            'learning_points' => 'nullable|array',
            'requirements' => 'nullable|array',
            'faqs' => 'nullable|array',
            'includes' => 'nullable|array',
        ]);

        // Process dynamic arrays to ensure they are properly formatted (remove empty strings)
        $learningPoints = collect($request->input('learning_points', []))->filter()->values()->all();
        $requirements = collect($request->input('requirements', []))->filter()->values()->all();
        $includes = collect($request->input('includes', []))->filter()->values()->all();

        // FAQs need special handling since they are an array of objects
        $faqs = collect($request->input('faqs', []))->filter(function ($faq) {
            return ! empty($faq['question']) && ! empty($faq['answer']);
        })->values()->all();

        // Handle status changes
        if ($request->has('submit_for_review')) {
            $validated['status'] = 'pending';
        } elseif ($request->has('publish_now')) {
            $validated['status'] = Auth::user()->auto_publish ? 'published' : 'pending';
        }

        $package->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'level' => $validated['level'] ?? null,
            'language' => $validated['language'] ?? null,
            'description' => $validated['description'] ?? null,
            'community_link' => $validated['community_link'] ?? null,

            // Arrays
            'learning_points' => count($learningPoints) > 0 ? $learningPoints : null,
            'requirements' => count($requirements) > 0 ? $requirements : null,
            'includes' => count($includes) > 0 ? $includes : null,
            'faqs' => count($faqs) > 0 ? $faqs : null,

            // Pricing
            'pricing_type' => $validated['pricing_type'],
            'price' => $validated['price'] ?? 0,
            'sale_price' => $validated['sale_price'] ?? null,
            'subscription_monthly' => $validated['subscription_monthly'] ?? null,
            'subscription_quarterly' => $validated['subscription_quarterly'] ?? null,
            'subscription_yearly' => $validated['subscription_yearly'] ?? null,
            'include_in_vip' => $request->has('include_in_vip'),
            'is_vip' => $request->has('is_vip'),
            'is_free' => $request->has('is_free'),

            'status' => $validated['status'] ?? $package->status,
        ]);

        // Sync courses (only courses belonging to this partner)
        $allowedCourseIds = Course::byUser(Auth::id())->pluck('id')->toArray();
        $courseIds = collect($validated['course_ids'] ?? [])
            ->filter(fn ($id) => in_array($id, $allowedCourseIds))
            ->values();

        $syncData = [];
        foreach ($courseIds as $position => $courseId) {
            $syncData[$courseId] = ['position' => $position];
        }
        $package->courses()->sync($syncData);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Paquete actualizado correctamente.',
                'slug' => $package->slug,
            ]);
        }

        return redirect()->back()->with('success', 'Paquete actualizado correctamente.');
    }

    /**
     * Delete the package.
     */
    public function destroy(CoursePackage $package)
    {
        $this->authorizePackage($package);

        $package->delete();

        return redirect()->route('partner.packages.index')
            ->with('success', 'Paquete eliminado correctamente.');
    }

    /**
     * Upload package cover image (AJAX).
     */
    public function uploadImage(Request $request, CoursePackage $package)
    {
        $this->authorizePackage($package);

        $allowedImageTypes = $this->fileUpload->getAllowedImageTypes();
        $maxImageSize = $this->fileUpload->getMaxImageSize();

        $request->validate([
            'image' => 'required|mimes:'.$allowedImageTypes.'|max:'.$maxImageSize,
        ], [
            'image.mimes' => 'La imagen debe ser de tipo: '.$allowedImageTypes.'.',
            'image.max' => 'La imagen no debe pesar más de '.($maxImageSize / 1024).'MB.',
        ]);

        $path = $this->fileUpload->replace($request->file('image'), 'packages/images', $package->image_path);
        $package->image_path = $path;
        $package->save();

        return response()->json([
            'success' => true,
            'image_url' => $package->image_url,
            'message' => 'Imagen actualizada correctamente.',
        ]);
    }

    /**
     * Change only the package status (AJAX).
     */
    public function changeStatus(Request $request, CoursePackage $package)
    {
        $this->authorizePackage($package);

        $validated = $request->validate([
            'status' => 'required|in:draft,pending,published',
        ]);

        // Only admins can publish directly
        if ($validated['status'] === 'published' && ! Auth::user()->auto_publish) {
            $validated['status'] = 'pending';
        }

        $package->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'status' => $package->status,
            'status_badge' => $package->status_badge,
        ]);
    }

    /**
     * Create promo video entry in Bunny Stream (returns TUS credentials).
     */
    public function createPromoVideo(Request $request, CoursePackage $package)
    {
        $this->authorizePackage($package);

        $oldVideoId = $package->promo_video_path;

        try {
            $data = $this->bunnyStream->createPromoVideoForPackage($package, $oldVideoId);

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
    public function savePromoVideo(Request $request, CoursePackage $package)
    {
        $this->authorizePackage($package);

        $validated = $request->validate([
            'video_id' => 'required|string',
            'library_id' => 'required|string',
        ]);

        $package->promo_video_url = $this->bunnyStream->getEmbedUrl($validated['video_id']);
        $package->promo_video_path = $validated['video_id'];
        $package->save();

        return response()->json([
            'success' => true,
            'video_url' => $package->promo_video_url,
            'message' => 'Video guardado correctamente.',
        ]);
    }

    /**
     * Authorize that the current user owns this package.
     */
    protected function authorizePackage(CoursePackage $package): void
    {
        if ($package->user_id != Auth::id() && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            abort(403, 'No tienes permiso para gestionar este paquete.');
        }
    }
}
