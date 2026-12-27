<?php

namespace App\Livewire\Partner\Resources;

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceLicense;
use App\Models\ResourceType;
use App\Models\ResourceUsage;
use App\Services\AIContentService;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Resource $resource;

    // General & SEO
    public $title;

    public $slug;

    public $resource_type_id;

    public $resource_category_id;

    public $short_description;

    public $description;

    // Pricing
    public $regular_price;

    public $price;

    // Others
    public $tags;

    public $requirements;

    public $changelog_content;

    public $changelog_version;

    public $partner_notes;

    // Dynamic Specs
    public $specs = [];

    public $specs_url = [];

    // Files and Images
    public $image;

    public $resource_files = [];

    public $new_link_url = '';

    public $new_link_name = '';

    // Collections (Passwords and Videos)
    public $passwords = [];

    public $videos = [];

    // Collections
    public $resource_usage_id;

    public $resource_license_id;

    // View data
    public $types = [];

    public $categories = [];

    public $usages = [];

    public $licenses = [];

    // UI state
    public $activeTab = 'general';

    public function updatedTitle($value)
    {
        $slugOwner = $this->resource->parent_id ? $this->resource->parent : $this->resource;
        $slugLocked = (bool) ($slugOwner?->slug_locked_at);

        if (! $this->resource->parent_id && ! $slugLocked) {
            $this->slug = Resource::generateSlug($value, $this->resource->id);
        }
    }

    public function updatedSlug($value)
    {
        $slugOwner = $this->resource->parent_id ? $this->resource->parent : $this->resource;
        $slugLocked = (bool) ($slugOwner?->slug_locked_at);

        if (! $this->resource->parent_id && ! $slugLocked) {
            $this->slug = Resource::generateSlug($value, $this->resource->id);
        }
    }

    public function mount(Resource $resource)
    {
        $user = Auth::user();
        if ($resource->user_id != $user->id && ! $user->hasAnyRole(['super-admin', 'admin'])) {
            abort(404);
        }

        $this->resource = $resource->load(['files', 'specValues.spec', 'draft', 'parent', 'type', 'changelogs']);

        if ($this->resource->status === 'active' && $this->resource->draft) {
            return redirect()->route('partner.resources.edit', $this->resource->draft->id);
        }

        $this->title = $this->resource->title;
        $this->slug = $this->resource->parent ? $this->resource->parent->slug : $this->resource->slug;
        $this->resource_type_id = $this->resource->resource_type_id;
        $this->resource_category_id = $this->resource->resource_category_id ?? ResourceCategory::first()->id;
        $this->resource_usage_id = $this->resource->resource_usage_id;
        $this->resource_license_id = $this->resource->resource_license_id;
        $this->short_description = $this->resource->short_description;
        $this->description = $this->resource->description;
        $this->regular_price = $this->resource->regular_price;
        $this->price = $this->resource->price;
        $this->tags = $this->resource->tags;
        $this->requirements = $this->resource->requirements;

        foreach ($this->resource->specValues as $val) {
            $this->specs[$val->resource_spec_id] = $val->value;
            if ($val->url_value) {
                $this->specs_url[$val->resource_spec_id] = $val->url_value;
            }
        }

        foreach ($this->resource->passwords ?? [] as $password) {
            $this->passwords['old_'.$password->id] = [
                'id' => $password->id,
                'label' => $password->label,
                'password' => $password->password,
            ];
        }

        foreach ($this->resource->videos ?? [] as $video) {
            $this->videos['old_'.$video->id] = [
                'id' => $video->id,
                'title' => $video->title,
                'url' => $video->url,
                'video_id' => $video->video_id,
                'library_id' => $video->library_id,
            ];
        }

        $this->types = ResourceType::where('is_active', true)->with('specs')->get();
        $this->categories = ResourceCategory::where('is_active', true)->whereNull('parent_id')->with('children')->get();
        $this->usages = ResourceUsage::all();
        $this->licenses = ResourceLicense::all();
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function addExternalLink()
    {
        $this->validate([
            'new_link_url' => 'required|url',
            'new_link_name' => 'required|string|max:255',
        ]);

        $this->resource->files()->create([
            'is_external' => true,
            'external_url' => $this->new_link_url,
            'file_name' => $this->new_link_name,
            'file_size' => 'Enlace Externo',
            'file_type' => 'url',
        ]);

        $this->new_link_url = '';
        $this->new_link_name = '';
        $this->resource->load('files');
        $this->resource->load('files');
        $this->dispatch('notify', ['message' => 'Enlace agregado correctamente.']);
    }

    public function deleteFile($fileId)
    {
        $file = $this->resource->files()->findOrFail($fileId);

        if (! $file->is_external && $file->file_path) {
            try {
                app(FileUploadService::class)->delete($file->file_path);
            } catch (\Exception $e) {
                $this->dispatch('notify', ['message' => 'Error de conexión FTP: '.$e->getMessage(), 'type' => 'error']);

                return;
            }
        }

        $file->delete();
        $this->resource->load('files');
    }

    public function addPassword()
    {
        $this->passwords['new_'.uniqid()] = ['id' => null, 'label' => '', 'password' => ''];
    }

    public function removePassword($index)
    {
        unset($this->passwords[$index]);
    }

    public function addVideo()
    {
        $this->videos['new_'.uniqid()] = ['id' => null, 'title' => '', 'url' => '', 'video_id' => null, 'library_id' => null];
    }

    public function removeVideo($index)
    {
        unset($this->videos[$index]);
    }

    public function addUploadedVideo($title, $videoId, $libraryId)
    {
        $this->videos['new_'.uniqid()] = [
            'id' => null,
            'title' => $title,
            'url' => '',
            'video_id' => $videoId,
            'library_id' => $libraryId,
        ];
    }

    public function generateAIContent($mode, AIContentService $aiService)
    {
        try {
            if ($mode === 'short_description' || $mode === 'both') {
                $desc = $aiService->generateShortDescription($this->title ?? '', $this->description ?? '');
                if ($desc) {
                    $this->short_description = $desc;
                }
            }

            if ($mode === 'tags' || $mode === 'both') {
                $generatedTags = $aiService->generateTags($this->title ?? '', $this->description ?? '');
                if ($generatedTags) {
                    $this->tags = $generatedTags;
                }
            }

            $this->dispatch('notify', ['message' => 'Contenido IA generado correctamente.']);
        } catch (\Exception $e) {
            $this->dispatch('notify', ['message' => 'Error generando contenido: '.$e->getMessage(), 'type' => 'error']);
        }
    }

    public function save($action = 'save')
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'resource_type_id' => 'required|exists:resource_types,id',
            'resource_category_id' => 'required|exists:resource_categories,id',
            'price' => 'nullable|numeric',
            'resource_files.*' => 'nullable|file|mimes:zip,rar|max:51200',
        ]);

        // Si es activo, clonar a draft antes de modificar
        if ($this->resource->status === 'active') {
            $draft = $this->resource->replicate();
            $draft->status = 'draft';
            $draft->parent_id = $this->resource->id;
            $draft->slug_locked_at = $this->resource->slug_locked_at;

            $baseSlug = $this->resource->slug.'-draft';
            $slug = $baseSlug;
            $counter = 1;
            while (Resource::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$counter++;
            }
            $draft->slug = $slug;
            $draft->save();

            foreach ($this->resource->specValues as $specValue) {
                $draft->specValues()->create([
                    'resource_spec_id' => $specValue->resource_spec_id,
                    'value' => $specValue->value,
                    'url_value' => $specValue->url_value,
                ]);
            }

            foreach ($this->resource->files as $file) {
                $draft->files()->create($file->only(['is_external', 'external_url', 'file_path', 'file_name', 'file_size', 'file_type']));
            }

            foreach ($this->resource->passwords as $password) {
                $draft->passwords()->create($password->only(['label', 'password']));
            }

            foreach ($this->resource->videos as $video) {
                $draft->videos()->create($video->only(['title', 'url', 'video_id', 'library_id']));
            }

            $this->resource = $draft;
        }

        $slugOwner = $this->resource->parent_id ? $this->resource->parent : $this->resource;
        $slugLocked = (bool) ($slugOwner?->slug_locked_at);

        if (! $this->resource->parent_id && ! $slugLocked) {
            $this->slug = Resource::generateSlug($this->slug ?: $this->title, $this->resource->id);
        }

        if ($action === 'submit_for_review') {
            $this->resource->status = 'pending';
        } elseif ($action === 'publish_now') {
            $this->resource->status = 'active';
            if (! $this->resource->slug_locked_at) {
                $this->resource->slug_locked_at = now();
            }
        }

        $this->resource->update([
            'title' => $this->title,
            'slug' => $this->slug ?? $this->resource->slug,
            'resource_type_id' => $this->resource_type_id,
            'resource_category_id' => $this->resource_category_id,
            'resource_usage_id' => $this->resource_usage_id ?: null,
            'resource_license_id' => $this->resource_license_id ?: null,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'regular_price' => $this->regular_price ?? 0,
            'price' => $this->price ?? 0,
            'tags' => $this->tags,
            'requirements' => $this->requirements,
        ]);

        try {
            if ($this->image) {
                $fileService = app(FileUploadService::class);
                $path = $fileService->replace($this->image, 'resources/images', $this->resource->image_path);
                $this->resource->update(['image_path' => $path]);
                $this->image = null;
            }

            if ($this->resource_files) {
                $fileService = app(FileUploadService::class);
                foreach ($this->resource_files as $file) {
                    $path = $fileService->upload($file, 'resources/files', false);
                    $this->resource->files()->create([
                        'is_external' => false,
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => round($file->getSize() / 1048576, 2).' MB',
                        'file_type' => $file->getClientOriginalExtension(),
                    ]);
                }
                $this->resource_files = [];
            }
        } catch (\Exception $e) {
            $this->dispatch('notify', ['message' => 'Error de conexión/almacenamiento: '.$e->getMessage(), 'type' => 'error']);

            return;
        }

        $this->resource->load('files');

        // Specs
        $this->resource->specValues()->delete();
        foreach ($this->specs as $specId => $val) {
            if ($val !== null && $val !== '') {
                $this->resource->specValues()->create([
                    'resource_spec_id' => $specId,
                    'value' => $val,
                    'url_value' => $this->specs_url[$specId] ?? null,
                ]);
            }
        }

        // Passwords
        $currentPasswordIds = collect($this->passwords)->filter(fn ($p) => isset($p['id']))->pluck('id')->toArray();
        $this->resource->passwords()->whereNotIn('id', $currentPasswordIds)->delete();
        foreach ($this->passwords as $passwordData) {
            if (isset($passwordData['id'])) {
                $this->resource->passwords()->where('id', $passwordData['id'])->update([
                    'label' => $passwordData['label'],
                    'password' => $passwordData['password'],
                ]);
            } else {
                if (! empty($passwordData['label']) || ! empty($passwordData['password'])) {
                    $this->resource->passwords()->create([
                        'label' => $passwordData['label'],
                        'password' => $passwordData['password'],
                    ]);
                }
            }
        }

        // Videos
        $currentVideoIds = collect($this->videos)->filter(fn ($v) => isset($v['id']))->pluck('id')->toArray();
        $this->resource->videos()->whereNotIn('id', $currentVideoIds)->delete();
        foreach ($this->videos as $videoData) {
            if (isset($videoData['id'])) {
                $this->resource->videos()->where('id', $videoData['id'])->update([
                    'title' => $videoData['title'],
                    'url' => $videoData['url'],
                    'video_id' => $videoData['video_id'],
                    'library_id' => $videoData['library_id'],
                ]);
            } else {
                if (! empty($videoData['title']) || ! empty($videoData['url']) || ! empty($videoData['video_id'])) {
                    $this->resource->videos()->create([
                        'title' => $videoData['title'],
                        'url' => $videoData['url'],
                        'video_id' => $videoData['video_id'],
                        'library_id' => $videoData['library_id'],
                    ]);
                }
            }
        }

        // Changelog
        if ($this->changelog_content) {
            $version = $this->changelog_version;
            if (! $version) {
                preg_match('/##\s*Versi[oó]n\s+([^\s]+)/i', $this->changelog_content, $matches);
                $version = $matches[1] ?? '1.0.0';
            }
            $this->resource->changelogs()->create([
                'version' => $version,
                'content' => $this->changelog_content,
            ]);
            $this->changelog_content = '';
            $this->changelog_version = '';
            $this->resource->load('changelogs');
        }

        // Parent approval
        if ($action === 'publish_now' && $this->resource->parent_id) {
            $parent = $this->resource->parent;
            $parent->update($this->resource->only([
                'title', 'resource_type_id', 'resource_category_id', 'short_description', 'description',
                'regular_price', 'price', 'tags', 'requirements', 'image_path',
            ]));

            $parent->specValues()->delete();
            foreach ($this->resource->specValues as $val) {
                $parent->specValues()->create($val->only(['resource_spec_id', 'value', 'url_value']));
            }

            $parent->files()->where('is_external', false)->get()->each(function ($f) {
                app(FileUploadService::class)->delete($f->file_path);
            });
            $parent->files()->delete();
            foreach ($this->resource->files as $file) {
                if ($file->is_external) {
                    $parent->files()->create($file->only(['is_external', 'external_url', 'file_name', 'file_size', 'file_type']));
                } else {
                    $newPath = app(FileUploadService::class)->copy($file->file_path, 'resources/files');
                    $parent->files()->create([
                        'is_external' => false,
                        'file_path' => $newPath,
                        'file_name' => $file->file_name,
                        'file_size' => $file->file_size,
                        'file_type' => $file->file_type,
                    ]);
                }
            }

            $parent->passwords()->delete();
            foreach ($this->resource->passwords as $password) {
                $parent->passwords()->create($password->only(['label', 'password']));
            }

            $parent->videos()->delete();
            foreach ($this->resource->videos as $video) {
                $parent->videos()->create($video->only(['title', 'url', 'video_id', 'library_id']));
            }

            $this->resource->delete();

            return redirect()->route('partner.resources.edit', $parent->id)->with('success', 'Actualización publicada exitosamente.');
        }

        $this->dispatch('notify', ['message' => 'Cambios guardados correctamente.']);
    }

    public function render()
    {
        return view('livewire.partner.resources.edit')
            ->extends('layouts.partner-editor')
            ->section('content');
    }
}
