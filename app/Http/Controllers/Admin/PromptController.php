<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiModel;
use App\Models\Prompt;
use App\Models\PromptCategory;
use App\Notifications\PromptStatusChanged;
use Illuminate\Http\Request;

class PromptController extends Controller
{
    // --- PROMPTS ---

    public function index()
    {
        $prompts = Prompt::with(['user', 'model', 'category'])->latest()->get();
        $models = AiModel::withCount('prompts')->get();
        $categories = PromptCategory::withCount('prompts')->get();

        return view('admin.prompts.index', compact('prompts', 'models', 'categories'));
    }

    /**
     * Get prompt data for edit modal (AJAX)
     */
    public function show($id)
    {
        $prompt = Prompt::with(['user', 'model', 'category'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'prompt' => [
                'id' => $prompt->id,
                'title' => $prompt->title,
                'slug' => $prompt->slug,
                'description' => $prompt->description,
                'prompt_text' => $prompt->prompt_text,
                'instructions' => $prompt->instructions,
                'price' => $prompt->price,
                'status' => $prompt->status,
                'ai_model_id' => $prompt->ai_model_id,
                'category_id' => $prompt->category_id,
                'image_url' => $prompt->image_url,
                'user' => [
                    'id' => $prompt->user->id,
                    'name' => $prompt->user->name,
                    'email' => $prompt->user->email,
                ],
                'model' => $prompt->model ? [
                    'id' => $prompt->model->id,
                    'name' => $prompt->model->name,
                ] : null,
                'category' => $prompt->category ? [
                    'id' => $prompt->category->id,
                    'name' => $prompt->category->name,
                ] : null,
            ],
        ]);
    }

    /**
     * Update prompt data (AJAX)
     */
    public function update(Request $request, $id)
    {
        $prompt = Prompt::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,pending,suspended,rejected',
            'ai_model_id' => 'required|exists:ai_models,id',
            'category_id' => 'nullable|exists:prompt_categories,id',
            'notify_user' => 'boolean',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $prompt->status;
        $notifyUser = $request->boolean('notify_user');
        $adminNotes = $request->admin_notes;

        // Update prompt (only editable fields)
        $prompt->fill([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'ai_model_id' => $validated['ai_model_id'],
            'category_id' => $validated['category_id'] ?? null,
        ]);
        $prompt->save();

        // Notify user if requested
        if ($notifyUser && $prompt->user) {
            $prompt->user->notify(new PromptStatusChanged(
                $prompt,
                $prompt->status,
                'updated',
                $adminNotes
            ));
        }

        return response()->json([
            'success' => true,
            'message' => $notifyUser
                ? 'Prompt actualizado y notificación enviada.'
                : 'Prompt actualizado correctamente.',
            'prompt' => [
                'id' => $prompt->id,
                'title' => $prompt->title,
                'status' => $prompt->status,
                'price' => $prompt->price,
            ],
        ]);
    }

    /**
     * Approve/Publish a pending prompt (AJAX)
     */
    public function approve(Request $request, $id)
    {
        $prompt = Prompt::findOrFail($id);

        $oldStatus = $prompt->status;
        $prompt->status = 'active';
        $prompt->save();

        // Always notify user on approval
        if ($prompt->user) {
            $prompt->user->notify(new PromptStatusChanged(
                $prompt,
                'active',
                'approved',
                $request->admin_notes
            ));
        }

        return response()->json([
            'success' => true,
            'message' => 'Prompt aprobado y publicado. Se ha notificado al usuario.',
            'status' => 'active',
        ]);
    }

    /**
     * Reject a prompt with reason (AJAX)
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|min:10|max:1000',
        ], [
            'admin_notes.required' => 'Debes proporcionar un motivo de rechazo.',
            'admin_notes.min' => 'El motivo debe tener al menos 10 caracteres.',
        ]);

        $prompt = Prompt::findOrFail($id);

        $prompt->status = 'suspended';
        $prompt->save();

        // Always notify user on rejection
        if ($prompt->user) {
            $prompt->user->notify(new PromptStatusChanged(
                $prompt,
                'suspended',
                'rejected',
                $request->admin_notes
            ));
        }

        return response()->json([
            'success' => true,
            'message' => 'Prompt rechazado. Se ha notificado al usuario con el motivo.',
            'status' => 'suspended',
        ]);
    }

    public function updatePromptStatus(Request $request, $id)
    {
        $prompt = Prompt::findOrFail($id);
        $oldStatus = $prompt->status;
        $prompt->status = $request->status;
        $prompt->save();

        // Notify user if status changed and notify flag is set
        if ($request->boolean('notify') && $prompt->user && $oldStatus !== $prompt->status) {
            $action = match ($prompt->status) {
                'active' => 'approved',
                'suspended' => 'suspended',
                default => 'updated'
            };

            $prompt->user->notify(new PromptStatusChanged(
                $prompt,
                $prompt->status,
                $action,
                $request->admin_notes
            ));
        }

        return response()->json([
            'success' => true,
            'message' => 'Estado del prompt actualizado.',
            'status' => $prompt->status,
        ]);
    }

    public function destroyPrompt($id)
    {
        Prompt::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Prompt eliminado correctamente.',
        ]);
    }

    // --- AI MODELS ---

    public function storeModel(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'developer' => 'nullable|string|max:255',
        ]);

        $model = AiModel::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Modelo creado correctamente.',
            'model' => $model,
        ]);
    }

    public function updateModel(Request $request, $id)
    {
        $model = AiModel::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'developer' => 'nullable|string|max:255',
        ]);

        $model->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Modelo actualizado correctamente.',
            'model' => $model,
        ]);
    }

    public function destroyModel($id)
    {
        AiModel::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Modelo eliminado correctamente.',
        ]);
    }

    // --- CATEGORIES ---

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:prompt_categories,slug',
        ]);

        $category = PromptCategory::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Categoría creada correctamente.',
            'category' => $category,
            'prompts_count' => 0,
        ]);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = PromptCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:prompt_categories,slug,'.$id,
        ]);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Categoría actualizada correctamente.',
            'category' => $category,
        ]);
    }

    public function destroyCategory($id)
    {
        PromptCategory::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Categoría eliminada correctamente.',
        ]);
    }
}
