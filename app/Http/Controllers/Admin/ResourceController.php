<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceFile;
use App\Models\ResourceLicense;
use App\Models\ResourceSpec;
use App\Models\ResourceSpecValue;
use App\Models\ResourceType;
use App\Models\ResourceUsage;
use App\Notifications\ResourceStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Resource::with(['type', 'category', 'user', 'usage', 'license', 'draft'])
            ->whereNull('parent_id')
            ->latest();
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%'.$request->search.'%')
                ->orWhere('resource_code', 'like', '%'.$request->search.'%');
        }
        if ($request->has('type') && $request->type != '') {
            $query->where('resource_type_id', $request->type);
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        } else {
            $query->where('status', '!=', 'draft');
        }
        $resources = $query->paginate(10);
        $types = ResourceType::withCount('specs')->get();
        $categories = ResourceCategory::with(['parent', 'children'])->get();
        $usages = ResourceUsage::all();
        $licenses = ResourceLicense::all();

        return view('admin.resources.index', compact('resources', 'types', 'categories', 'usages', 'licenses'));
    }

    public function show($id)
    {
        $resource = Resource::with(['type', 'category', 'user', 'usage', 'license', 'files', 'specValues.spec'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'resource' => $resource,
            'image_url' => $resource->image_url,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $resource = Resource::with('user')->findOrFail($id);
        $request->validate([
            'status' => 'required|in:active,pending,draft,rejected,hidden',
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        $oldStatus = $resource->status;
        $newStatus = $request->status;
        $adminNotes = $request->admin_notes;
        if ($newStatus === 'active' && $resource->parent_id) {
            $parent = \App\Models\Resource::findOrFail($resource->parent_id);
            $parent->update($resource->only([
                'title', 'description', 'short_description',
                'resource_type_id', 'resource_category_id',
                'resource_usage_id', 'resource_license_id',
                'price', 'regular_price', 'is_vip',
                'tags', 'image_path',
            ]));
            ResourceSpecValue::where('resource_id', $parent->id)->delete();
            ResourceSpecValue::where('resource_id', $resource->id)
                ->update(['resource_id' => $parent->id]);
            ResourceFile::where('resource_id', $parent->id)->delete();
            ResourceFile::where('resource_id', $resource->id)
                ->update(['resource_id' => $parent->id]);
            $parent->update([
                'status' => 'active',
                'slug_locked_at' => $parent->slug_locked_at ?? now(),
                'admin_notes' => $adminNotes,
                'reviewed_at' => now(),
                'reviewed_by' => auth()->id(),
            ]);
            if ($parent->user) {
                $parent->user->notify(new ResourceStatusChanged($parent, 'active', $adminNotes));
            }
            $resource->delete();
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Actualización aprobada y publicada correctamente.',
                ]);
            }

            return back()->with('success', 'Actualización aprobada y publicada.');
        }
        $resource->update([
            'status' => $newStatus,
            'slug_locked_at' => $newStatus === 'active'
                ? ($resource->slug_locked_at ?? now())
                : $resource->slug_locked_at,
            'admin_notes' => $adminNotes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);
        if ($oldStatus !== $newStatus && $resource->user && in_array($newStatus, ['active', 'rejected', 'hidden'])) {
            $resource->user->notify(new ResourceStatusChanged($resource, $newStatus, $adminNotes));
        }
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado a '.Resource::getStatuses()[$newStatus] ?? $newStatus,
            ]);
        }

        return back()->with('success', 'Estado actualizado.');
    }

    /**
     * Update resource title and price (Admin only)
     */
    public function update(Request $request, $id)
    {
        $resource = Resource::with('user')->findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'slug' => 'required|string|max:255|unique:resources,slug,'.$id,
            'resource_type_id' => 'required|exists:resource_types,id',
            'resource_category_id' => 'required|exists:resource_categories,id',
            'notify_user' => 'boolean',
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        $oldPrice = $resource->price;
        $oldTitle = $resource->title;
        $notifyUser = $request->boolean('notify_user');
        $adminNotes = $request->admin_notes;
        // Update resource
        $resource->update([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'slug' => Str::slug($validated['slug']),
            'resource_type_id' => $validated['resource_type_id'],
            'resource_category_id' => $validated['resource_category_id'],
            'admin_notes' => $adminNotes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);
        // Notify user if requested
        if ($notifyUser && $resource->user) {
            $resource->user->notify(new ResourceStatusChanged(
                $resource,
                $resource->status,
                $adminNotes
            ));
        }
        $message = $notifyUser
            ? 'Recurso actualizado y notificación enviada.'
            : 'Recurso actualizado correctamente.';
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'resource' => [
                    'id' => $resource->id,
                    'title' => $resource->title,
                    'price' => $resource->price,
                ],
            ]);
        }

        return back()->with('success', $message);
    }

    public function getSpecs($typeId)
    {
        $specs = ResourceSpec::where('resource_type_id', $typeId)
            ->orderBy('sort_order')
            ->get();

        return response()->json($specs);
    }

    public function storeSpec(Request $request)
    {
        $request->validate([
            'resource_type_id' => 'required|exists:resource_types,id',
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,text_link,number,date,boolean,url',
            'icon' => 'nullable|string|max:255',
            'is_link_button' => 'nullable|boolean',
        ]);
        $maxOrder = ResourceSpec::where('resource_type_id', $request->resource_type_id)
            ->max('sort_order') ?? 0;
        $spec = ResourceSpec::create([
            'resource_type_id' => $request->resource_type_id,
            'label' => $request->label,
            'type' => $request->type,
            'icon' => $request->icon,
            'is_link_button' => $request->is_link_button ?? false,
            'sort_order' => $maxOrder + 1,
        ]);

        return response()->json(['success' => true, 'spec' => $spec]);
    }

    public function updateSpec(Request $request, $id)
    {
        $spec = ResourceSpec::findOrFail($id);
        $request->validate([
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,text_link,number,date,boolean,url',
            'icon' => 'nullable|string|max:255',
            'is_link_button' => 'nullable|boolean',
        ]);
        $spec->update([
            'label' => $request->label,
            'type' => $request->type,
            'icon' => $request->icon,
            'is_link_button' => $request->is_link_button ?? false,
        ]);

        return response()->json(['success' => true, 'spec' => $spec]);
    }

    public function reorderSpecs(Request $request)
    {
        $request->validate([
            'specs' => 'required|array',
            'specs.*.id' => 'required|exists:resource_specs,id',
            'specs.*.sort_order' => 'required|integer',
        ]);
        foreach ($request->specs as $item) {
            ResourceSpec::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    public function destroySpec($id)
    {
        $spec = ResourceSpec::findOrFail($id);
        $spec->delete();

        return response()->json(['success' => true]);
    }

    public function storeType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:resource_types,slug',
            'icon' => 'nullable|string|max:255',
        ]);
        ResourceType::create($request->only('name', 'slug', 'icon'));

        return back()->with('success', 'Tipo de recurso creado correctamente.');
    }

    public function updateType(Request $request, $id)
    {
        $type = ResourceType::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:resource_types,slug,'.$id,
            'icon' => 'nullable|string|max:255',
        ]);
        $type->update($request->only('name', 'slug', 'icon'));

        return back()->with('success', 'Tipo actualizado correctamente.');
    }

    public function destroyType($id)
    {
        $item = ResourceType::findOrFail($id);
        if ($item->resources()->count() > 0) {
            return back()->withErrors('No se puede eliminar porque tiene recursos asociados.');
        }
        $item->delete();

        return back()->with('success', 'Tipo eliminado.');
    }

    public function toggleTypeStatus(Request $request, $id)
    {
        $item = ResourceType::findOrFail($id);

        // Si intenta desactivar y tiene recursos asociados, arrojar error
        if ($item->is_active && $item->resources()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede desactivar porque tiene recursos vinculados.',
            ], 422);
        }

        $item->update(['is_active' => ! $item->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado correctamente.',
            'is_active' => $item->is_active,
        ]);
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:resource_categories,slug',
            'parent_id' => 'nullable|exists:resource_categories,id',
        ]);
        ResourceCategory::create($request->only('name', 'slug', 'parent_id'));

        return back()->with('success', 'Categoría creada correctamente.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = ResourceCategory::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:resource_categories,slug,'.$id,
            'parent_id' => 'nullable|exists:resource_categories,id',
        ]);
        $category->update($request->only('name', 'slug', 'parent_id'));

        return back()->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroyCategory($id)
    {
        $item = ResourceCategory::findOrFail($id);
        if ($item->resources()->count() > 0) {
            return back()->withErrors('No se puede eliminar porque tiene recursos asociados.');
        }
        $item->delete();

        return back()->with('success', 'Categoría eliminada.');
    }

    public function toggleCategoryStatus(Request $request, $id)
    {
        $item = ResourceCategory::findOrFail($id);

        $hasResources = $item->resources()->count() > 0;

        // Si es categoría principal, verificar subcategorías
        if (! $item->parent_id) {
            $childrenIds = $item->children()->pluck('id');
            if ($childrenIds->count() > 0) {
                $hasChildResources = \App\Models\Resource::whereIn('resource_category_id', $childrenIds)->count() > 0;
                if ($hasChildResources) {
                    $hasResources = true;
                }
            }
        }

        // Si intenta desactivar y tiene recursos asociados, arrojar error
        if ($item->is_active && $hasResources) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede desactivar porque tiene recursos vinculados.',
            ], 422);
        }

        $item->update(['is_active' => ! $item->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado correctamente.',
            'is_active' => $item->is_active,
        ]);
    }

    public function storeUsage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        ResourceUsage::create($request->only('name', 'description'));

        return back()->with('success', 'Tipo de uso creado correctamente.');
    }

    public function updateUsage(Request $request, $id)
    {
        $usage = ResourceUsage::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $usage->update($request->only('name', 'description'));

        return back()->with('success', 'Uso actualizado correctamente.');
    }

    public function destroyUsage($id)
    {
        $item = ResourceUsage::findOrFail($id);
        if ($item->resources()->count() > 0) {
            return back()->withErrors('No se puede eliminar porque tiene recursos asociados.');
        }
        $item->delete();

        return back()->with('success', 'Uso eliminado.');
    }

    public function storeLicense(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'reference_url' => 'nullable|url',
        ]);
        ResourceLicense::create($request->only('name', 'reference_url'));

        return back()->with('success', 'Licencia creada correctamente.');
    }

    public function updateLicense(Request $request, $id)
    {
        $license = ResourceLicense::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'reference_url' => 'nullable|url',
        ]);
        $license->update($request->only('name', 'reference_url'));

        return back()->with('success', 'Licencia actualizada correctamente.');
    }

    public function destroyLicense($id)
    {
        $item = ResourceLicense::findOrFail($id);
        if ($item->resources()->count() > 0) {
            return back()->withErrors('No se puede eliminar porque tiene recursos asociados.');
        }
        $item->delete();

        return back()->with('success', 'Licencia eliminada.');
    }

    public function destroy(Request $request, $id)
    {
        $resource = Resource::findOrFail($id);
        $resource->delete();
        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Recurso eliminado correctamente']);
        }

        return back()->with('success', 'Recurso eliminado correctamente.');
    }
}
