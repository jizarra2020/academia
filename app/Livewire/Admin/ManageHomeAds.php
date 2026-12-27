<?php

namespace App\Livewire\Admin;

use App\Models\HomeAd;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManageHomeAds extends Component
{
    use WithFileUploads;

    public $showModal = false;

    public $editingId = null;

    // Form fields
    public $title = '';

    public $subtitle = '';

    public $description = '';

    public $image = '';           // Stored image path

    public $newImage = null;      // Temporary uploaded file

    public $cta_text = '';

    public $cta_url = '';

    public $cta_secondary_text = '';

    public $cta_secondary_url = '';

    public $badge_text = '';

    public $sort_order = 0;

    public $is_active = true;

    public $starts_at = '';

    public $ends_at = '';

    protected function rules()
    {
        // Get allowed image types from settings
        $allowedTypes = Setting::get('allowed_image_types', 'jpg,jpeg,png,webp,gif,avif');

        return [
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'newImage' => 'nullable|file|mimes:'.$allowedTypes.'|max:10240',
            'cta_text' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:500',
            'cta_secondary_text' => 'nullable|string|max:100',
            'cta_secondary_url' => 'nullable|string|max:500',
            'badge_text' => 'nullable|string|max:50',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ];
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $ad = HomeAd::findOrFail($id);

        $this->editingId = $ad->id;
        $this->title = $ad->title;
        $this->subtitle = $ad->subtitle ?? '';
        $this->description = $ad->description ?? '';
        $this->image = $ad->image ?? '';
        $this->newImage = null;
        $this->cta_text = $ad->cta_text ?? '';
        $this->cta_url = $ad->cta_url ?? '';
        $this->cta_secondary_text = $ad->cta_secondary_text ?? '';
        $this->cta_secondary_url = $ad->cta_secondary_url ?? '';
        $this->badge_text = $ad->badge_text ?? '';
        $this->sort_order = $ad->sort_order;
        $this->is_active = $ad->is_active;
        $this->starts_at = $ad->starts_at ? $ad->starts_at->format('Y-m-d\TH:i') : '';
        $this->ends_at = $ad->ends_at ? $ad->ends_at->format('Y-m-d\TH:i') : '';

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $imagePath = $this->image;

        // Handle image upload
        if ($this->newImage) {
            $imagePath = $this->uploadImage($this->newImage);
        }

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle ?: null,
            'description' => $this->description ?: null,
            'image' => $imagePath ?: null,
            'cta_text' => $this->cta_text ?: null,
            'cta_url' => $this->cta_url ?: null,
            'cta_secondary_text' => $this->cta_secondary_text ?: null,
            'cta_secondary_url' => $this->cta_secondary_url ?: null,
            'badge_text' => $this->badge_text ?: null,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'starts_at' => $this->starts_at ?: null,
            'ends_at' => $this->ends_at ?: null,
        ];

        if ($this->editingId) {
            HomeAd::findOrFail($this->editingId)->update($data);
            session()->flash('message', 'Anuncio actualizado correctamente.');
        } else {
            HomeAd::create($data);
            session()->flash('message', 'Anuncio creado correctamente.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    /**
     * Upload image to storage or Bunny CDN (same pattern as UploadSettingsFileController)
     * Returns RELATIVE PATH only, not full URL
     */
    protected function uploadImage($file)
    {
        $filename = uniqid().'_'.time().'.'.$file->getClientOriginalExtension();

        $bunnyActive = (bool) Setting::get('bunny_active', false);

        if ($bunnyActive) {
            // Upload to Bunny CDN using same pattern as UploadSettingsFileController
            $basePath = trim(Setting::get('bunny_base_path', '/uploads/'), '/');
            $path = $basePath.'/home-ads/'.$filename;

            try {
                $contents = file_get_contents($file->getPathname());

                if ($contents === false) {
                    throw new \Exception('No se pudo leer el archivo temporal');
                }

                Storage::disk('bunny')->put($path, $contents);

                // Return RELATIVE PATH, not full URL
                return $path;

            } catch (\Exception $e) {
                // Fallback to local if Bunny fails
                \Log::error('Bunny CDN upload failed for home ad', ['error' => $e->getMessage()]);
            }
        }

        // Local storage - return RELATIVE PATH
        $path = 'home-ads/'.$filename;
        $contents = file_get_contents($file->getPathname());
        Storage::disk('public')->put($path, $contents);

        // Return RELATIVE PATH, not full URL
        return $path;
    }

    public function removeImage()
    {
        $this->image = '';
        $this->newImage = null;
    }

    public function toggleActive($id)
    {
        $ad = HomeAd::findOrFail($id);
        $ad->update(['is_active' => ! $ad->is_active]);
    }

    public function delete($id)
    {
        HomeAd::findOrFail($id)->delete();
        session()->flash('message', 'Anuncio eliminado correctamente.');
    }

    public function updateOrder($items)
    {
        foreach ($items as $item) {
            HomeAd::where('id', $item['value'])->update(['sort_order' => $item['order']]);
        }
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->title = '';
        $this->subtitle = '';
        $this->description = '';
        $this->image = '';
        $this->newImage = null;
        $this->cta_text = '';
        $this->cta_url = '';
        $this->cta_secondary_text = '';
        $this->cta_secondary_url = '';
        $this->badge_text = '';
        $this->sort_order = HomeAd::max('sort_order') + 1 ?? 0;
        $this->is_active = true;
        $this->starts_at = '';
        $this->ends_at = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('admin.home.anuncios', [
            'ads' => HomeAd::ordered()->get(),
        ])->extends('layouts.admin')->section('content');
    }
}
