<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with(['user', 'category'])->latest()->get();
        $categories = BlogCategory::withCount('posts')->with('parent')->get();

        return view('admin.blog.index', compact('posts', 'categories'));
    }

    // BLOG POST METHODS

    public function updateBlogStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:published,pending,draft,rejected',
        ]);

        $post = BlogPost::findOrFail($id);
        $post->status = $request->status;

        // Set published_at when publishing
        if ($request->status === 'published' && ! $post->published_at) {
            $post->published_at = now();
        }

        $post->save();

        return response()->json([
            'success' => true,
            'message' => 'Estado del artículo actualizado a '.$post->status,
            'status' => $post->status,
        ]);
    }

    public function destroyBlogPost($id)
    {
        $post = BlogPost::findOrFail($id);

        // Delete image from both disks if exists
        if ($post->image_path) {
            if (Storage::disk('bunny')->exists($post->image_path)) {
                Storage::disk('bunny')->delete($post->image_path);
            }
            if (Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Artículo eliminado correctamente.',
        ]);
    }

    // BLOG CATEGORY METHODS

    public function storeCategory(Request $request)
    {
        $allowedTypes = Setting::get('allowed_image_types', 'jpg,jpeg,png,webp,svg,gif,avif');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:blog_categories,id',
            'image' => 'nullable|file|mimes:'.$allowedTypes.'|max:2048',
        ]);

        $slug = Str::slug($validated['name']);

        // Detectar si Bunny está activo
        $bunnyActive = (bool) Setting::get('bunny_active', false);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_blog_cat_'.Str::slug($validated['name']).'.'.$file->extension();

            if ($bunnyActive) {
                try {
                    $basePath = trim(Setting::get('bunny_base_path', '/uploads/'), '/');
                    $imagePath = $basePath.'/blog/categories/'.$filename;

                    $contents = file_get_contents($file->getPathname());
                    Storage::disk('bunny')->put($imagePath, $contents);
                } catch (\Exception $e) {
                    $imagePath = 'blog/categories/'.$filename;
                    $contents = file_get_contents($file->getPathname());
                    Storage::disk('public')->put($imagePath, $contents);
                }
            } else {
                $imagePath = 'blog/categories/'.$filename;
                $contents = file_get_contents($file->getPathname());
                Storage::disk('public')->put($imagePath, $contents);
            }
        }

        $category = BlogCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => $validated['parent_id'] ?? null,
            'image_path' => $imagePath,
        ]);

        $category->load('parent');

        return response()->json([
            'success' => true,
            'message' => 'Categoría creada correctamente.',
            'category' => $category,
            'posts_count' => 0,
        ]);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = BlogCategory::findOrFail($id);

        $allowedTypes = Setting::get('allowed_image_types', 'jpg,jpeg,png,webp,svg,gif,avif');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:blog_categories,id',
            'image' => 'nullable|file|mimes:'.$allowedTypes.'|max:2048',
        ]);

        $slug = Str::slug($validated['name']);

        // Detectar si Bunny está activo
        $bunnyActive = (bool) Setting::get('bunny_active', false);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image from both disks
            if ($category->image_path) {
                if (Storage::disk('bunny')->exists($category->image_path)) {
                    Storage::disk('bunny')->delete($category->image_path);
                }
                if (Storage::disk('public')->exists($category->image_path)) {
                    Storage::disk('public')->delete($category->image_path);
                }
            }

            $file = $request->file('image');
            $filename = time().'_blog_cat_'.Str::slug($validated['name']).'.'.$file->extension();

            if ($bunnyActive) {
                try {
                    $basePath = trim(Setting::get('bunny_base_path', '/uploads/'), '/');
                    $category->image_path = $basePath.'/blog/categories/'.$filename;

                    $contents = file_get_contents($file->getPathname());
                    Storage::disk('bunny')->put($category->image_path, $contents);
                } catch (\Exception $e) {
                    $category->image_path = 'blog/categories/'.$filename;
                    $contents = file_get_contents($file->getPathname());
                    Storage::disk('public')->put($category->image_path, $contents);
                }
            } else {
                $category->image_path = 'blog/categories/'.$filename;
                $contents = file_get_contents($file->getPathname());
                Storage::disk('public')->put($category->image_path, $contents);
            }
        }

        $category->name = $validated['name'];
        $category->slug = $slug;
        $category->parent_id = $validated['parent_id'] ?? null;
        $category->save();

        $category->load('parent');
        $category->loadCount('posts');

        return response()->json([
            'success' => true,
            'message' => 'Categoría actualizada correctamente.',
            'category' => $category,
        ]);
    }

    public function destroyCategory($id)
    {
        $category = BlogCategory::findOrFail($id);

        // Delete image from both disks if exists
        if ($category->image_path) {
            if (Storage::disk('bunny')->exists($category->image_path)) {
                Storage::disk('bunny')->delete($category->image_path);
            }
            if (Storage::disk('public')->exists($category->image_path)) {
                Storage::disk('public')->delete($category->image_path);
            }
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Categoría eliminada correctamente.',
        ]);
    }
}
