<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\AiModel;
use App\Models\Prompt;
use App\Models\PromptCategory;
use App\Models\Setting;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PromptController extends Controller
{
    protected FileUploadService $fileUpload;

    public function __construct(FileUploadService $fileUpload)
    {
        $this->fileUpload = $fileUpload;
    }

    /**
     * Display listing of user's prompts.
     */
    public function index()
    {
        $prompts = Prompt::byUser(Auth::id())
            ->with(['aiModel', 'category'])
            ->latest()
            ->paginate(12);

        $aiModels = AiModel::all();
        $categories = PromptCategory::all();

        return view('partner.prompts.index', compact('prompts', 'aiModels', 'categories'));
    }

    /**
     * Store a new prompt (from modal).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'ai_model_id' => 'required|exists:ai_models,id',
        ]);

        $prompt = Prompt::create([
            'user_id' => Auth::id(),
            'ai_model_id' => $validated['ai_model_id'],
            'category_id' => PromptCategory::first()->id ?? 1,
            'title' => $validated['title'],
            'description' => '',
            'prompt_text' => '',
            'price' => 0,
            'status' => 'draft',
        ]);

        return redirect()->route('partner.prompts.edit', $prompt->slug)
            ->with('success', 'Prompt creado. ¡Ahora completa los detalles!');
    }

    /**
     * Show edit form.
     */
    public function edit(Prompt $prompt)
    {
        // Ensure user owns this prompt
        if ($prompt->user_id != Auth::id()) {
            abort(403, 'No tienes permiso para editar este prompt.');
        }

        $aiModels = AiModel::all();
        $categories = PromptCategory::all();

        return view('partner.prompts.edit', compact('prompt', 'aiModels', 'categories'));
    }

    /**
     * Update prompt.
     */
    public function update(Request $request, Prompt $prompt)
    {
        // Ensure user owns this prompt
        if ($prompt->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        try {
            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'ai_model_id' => 'sometimes|required|exists:ai_models,id',
                'category_id' => 'sometimes|required|exists:prompt_categories,id',
                'description' => 'nullable|string|max:1000',
                'prompt_text' => 'required|string|min:10',
                'instructions' => 'nullable|string',
                'parameters' => 'nullable|array',
                'parameters.*.name' => 'nullable|string|max:100',
                'parameters.*.value' => 'nullable|string|max:500',
                'price' => 'nullable|numeric|min:0',
                // is_vip removed - VIP access is now automatic via plan type
                'status' => 'nullable|in:draft,pending,published,active',
            ], [
                'prompt_text.required' => 'El prompt no puede estar vacío.',
                'prompt_text.min' => 'El prompt debe tener al menos 10 caracteres.',
                'title.required' => 'El título es obligatorio.',
                'title.max' => 'El título no puede exceder 255 caracteres.',
            ]);

            $prompt->update($validated);

            // Handle publish workflow
            if ($request->has('publish_now')) {
                if (Auth::user()->auto_publish) {
                    $prompt->update(['status' => 'active']);
                } else {
                    $prompt->update(['status' => 'pending']);
                }
            } elseif ($request->has('submit_for_review')) {
                $prompt->update(['status' => 'pending']);
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Prompt actualizado correctamente.',
                    'prompt' => $prompt->fresh(),
                ]);
            }

            return redirect()->back()->with('success', 'Prompt actualizado correctamente.');
        } catch (ValidationException $e) {
            if ($request->wantsJson() || $request->ajax()) {
                // Get first validation error message
                $firstError = collect($e->errors())->flatten()->first();

                return response()->json([
                    'success' => false,
                    'error' => $firstError,
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Error al guardar el prompt. Verifica que todos los campos estén completos.',
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Upload prompt image.
     */
    /**
     * Upload prompt image (Gallery).
     */
    public function uploadImage(Request $request, Prompt $prompt)
    {
        // Ensure user owns this prompt
        if ($prompt->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        try {
            // Use centralized settings from FileUploadService
            $allowedTypes = $this->fileUpload->getAllowedImageTypes();
            $maxSize = $this->fileUpload->getMaxImageSize();

            $request->validate([
                'image' => "required|file|mimes:{$allowedTypes}|max:{$maxSize}",
            ]);

            $path = $this->fileUpload->replace(
                $request->file('image'),
                'prompts/images'
            );

            // Create gallery entry
            $promptImage = $prompt->images()->create([
                'image_path' => $path,
            ]);

            // If prompt has no main image, set this one
            if (! $prompt->image_path) {
                $prompt->update(['image_path' => $path]);
            }

            return response()->json([
                'success' => true,
                'image_id' => $promptImage->id,
                'image_url' => $this->getFileUrl($path),
                'message' => 'Imagen añadida a la galería.',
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

    /**
     * Delete an image from gallery
     */
    public function deleteImage(Prompt $prompt, $imageId)
    {
        if ($prompt->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        $image = $prompt->images()->find($imageId);
        if (! $image) {
            return response()->json(['success' => false, 'error' => 'Imagen no encontrada'], 404);
        }

        try {
            // Delete file using service (wrapper around storage/bunny)
            $this->fileUpload->delete($image->image_path);

            // If this was the cover image, clear it or set another one
            if ($prompt->image_path === $image->image_path) {
                $nextImage = $prompt->images()->where('id', '!=', $image->id)->first();
                $prompt->update(['image_path' => $nextImage ? $nextImage->image_path : null]);
            }

            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Imagen eliminada.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Helper to get URL (duplicated logic from model for JSON response)
     */
    private function getFileUrl($path)
    {
        if (! $path) {
            return null;
        }

        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');

            return $pullZone.'/'.ltrim($path, '/');
        }

        return Storage::url($path);
    }

    /**
     * Set image as cover.
     */
    /**
     * Update prompt cover image directly.
     */
    public function updateCover(Request $request, Prompt $prompt)
    {
        // Ensure user owns this prompt
        if ($prompt->user_id != Auth::id()) {
            return response()->json(['success' => false, 'error' => 'No autorizado'], 403);
        }

        try {
            $allowedTypes = $this->fileUpload->getAllowedImageTypes();
            if (empty($allowedTypes)) {
                $allowedTypes = 'jpg,jpeg,png,webp';
            } // Fallback

            $maxSize = $this->fileUpload->getMaxImageSize();

            $request->validate([
                'image' => "required|file|mimes:{$allowedTypes}|max:{$maxSize}",
            ]);

            // Replace old cover with new one
            $path = $this->fileUpload->replace(
                $request->file('image'),
                'prompts/images',
                $prompt->image_path
            );

            $prompt->update(['image_path' => $path]);

            return response()->json([
                'success' => true,
                'image_url' => $this->getFileUrl($path),
                'message' => 'Portada actualizada correctamente.',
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

    /**
     * Delete a prompt.
     */
    public function destroy(Prompt $prompt)
    {
        // Ensure user owns this prompt
        if ($prompt->user_id != Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        // Delete image if exists
        if ($prompt->image_path) {
            $this->fileUpload->delete($prompt->image_path);
        }

        $prompt->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Prompt eliminado correctamente.',
            ]);
        }

        return redirect()->route('partner.prompts.index')
            ->with('success', 'Prompt eliminado correctamente.');
    }
}
