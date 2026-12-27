<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with(['user', 'category'])->latest();

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%'.$request->search.'%')
                ->orWhereHas('user', function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->search.'%');
                });
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $services = $query->paginate(10);
        $categories = ServiceCategory::with(['parent', 'children'])->withCount('services')->get();

        return view('admin.services.index', compact('services', 'categories'));
    }

    // --- Category Management ---

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:service_categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($request->name);
        if (ServiceCategory::where('slug', $slug)->exists()) {
            $slug .= '-'.time();
        }

        $imagePath = null;
        // Image upload disabled
        // if ($request->hasFile('image')) {
        //     $file = $request->file('image');
        //     $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        //     $imagePath = $file->storeAs('service-categories', $filename, 'public');
        // }

        $category = ServiceCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'parent_id' => $request->parent_id,
            'image_path' => $imagePath,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Categoría creada', 'category' => $category]);
        }

        return back()->with('success', 'Categoría creada correctamente.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = ServiceCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:service_categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'parent_id' => $request->parent_id,
        ];

        if ($category->name !== $request->name) {
            $slug = Str::slug($request->name);
            if (ServiceCategory::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug .= '-'.time();
            }
            $data['slug'] = $slug;
        }

        // Image upload disabled
        // if ($request->hasFile('image')) {
        //     $file = $request->file('image');
        //     $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        //     $data['image_path'] = $file->storeAs('service-categories', $filename, 'public');
        // }

        $category->update($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Categoría actualizada', 'category' => $category]);
        }

        return back()->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroyCategory($id)
    {
        $category = ServiceCategory::withCount('services')->findOrFail($id);

        if ($category->services_count > 0) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'No se puede eliminar: tiene servicios activos.']);
            }

            return back()->with('error', 'No se puede eliminar: tiene servicios activos.');
        }

        $category->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Categoría eliminada']);
        }

        return back()->with('success', 'Categoría eliminada.');
    }

    public function toggleCategoryStatus(Request $request, $id)
    {
        $item = ServiceCategory::findOrFail($id);

        $hasServices = $item->services()->count() > 0;

        // Si es categoría principal, verificar subcategorías
        if (! $item->parent_id) {
            $childrenIds = $item->children()->pluck('id');
            if ($childrenIds->count() > 0) {
                $hasChildServices = Service::whereIn('category_id', $childrenIds)->count() > 0;
                if ($hasChildServices) {
                    $hasServices = true;
                }
            }
        }

        // Si intenta desactivar y tiene servicios asociados, arrojar error
        if ($item->is_active && $hasServices) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede desactivar porque tiene servicios vinculados.',
            ], 422);
        }

        $item->update(['is_active' => ! $item->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado correctamente.',
            'is_active' => $item->is_active,
        ]);
    }

    // --- Service Management ---

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'slug' => 'required|string|max:255|unique:services,slug,'.$id,
        ]);

        $service->update([
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->slug),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Servicio actualizado correctamente', 'service' => $service]);
        }

        return back()->with('success', 'Servicio actualizado correctamente.');
    }

    public function updateStatus(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $request->validate(['status' => 'required|in:draft,public,hidden,pending,suspended,rejected']);

        $service->update(['status' => $request->status]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Estado actualizado']);
        }

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Servicio eliminado']);
        }

        return back()->with('success', 'Servicio eliminado.');
    }
}
