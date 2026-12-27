<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Centralized file upload service.
 *
 * This service handles all file uploads in the application, ensuring:
 * - Consistent path structure respecting bunny_base_path from settings
 * - SEO-friendly filenames based on original file names
 * - Support for both BunnyCDN and local storage
 * - Automatic deletion of old files when updating
 * - Automatic image optimization to AVIF format
 */
class FileUploadService
{
    protected ?ImageOptimizationService $imageOptimizer = null;

    /**
     * Get the image optimization service instance
     */
    protected function getImageOptimizer(): ImageOptimizationService
    {
        if (! $this->imageOptimizer) {
            $this->imageOptimizer = new ImageOptimizationService;
        }

        return $this->imageOptimizer;
    }

    /**
     * Upload a file to the configured storage (BunnyCDN or local).
     * Uses SEO-friendly filenames based on original file name.
     * Automatically optimizes images to AVIF if enabled.
     *
     * @param  UploadedFile  $file  The uploaded file
     * @param  string  $folder  The folder path (e.g., 'resources/images', 'courses/thumbnails')
     * @param  bool  $optimizeImage  Whether to optimize images (default: true)
     * @return string The stored file path
     */
    public function upload(UploadedFile $file, string $folder, bool $optimizeImage = true): string
    {
        // Generate SEO-friendly filename base
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slugName = Str::slug($originalName, '-');
        $extension = strtolower($file->getClientOriginalExtension());

        // Check if this is an image that should be optimized
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        $optimizer = $this->getImageOptimizer();

        if ($optimizeImage && in_array($extension, $imageExtensions) && $optimizer->isEnabled()) {
            $quality = $optimizer->getQuality();
            $result = $optimizer->optimize($file, $quality);

            if ($result['converted']) {
                // Use the converted file
                $extension = $result['extension'];
                $tempPath = $result['file'];
                $filename = $slugName.'_'.time().'.'.$extension;

                return $this->uploadFromPath($tempPath, $folder, $filename);
            }
        }

        // Original upload logic (no optimization or optimization failed)
        $filename = $slugName.'_'.time().'.'.$extension;

        $bunnyActive = $this->isBunnyActive();

        if ($bunnyActive) {
            $basePath = $this->getBunnyBasePath();
            $directory = $basePath.'/'.$folder;
            Storage::disk('bunny')->putFileAs($directory, $file, $filename);

            return $directory.'/'.$filename;
        } else {
            // Use 'public' disk explicitly to ensure availability via web
            Storage::disk('public')->putFileAs($folder, $file, $filename);

            return $folder.'/'.$filename;
        }
    }

    /**
     * Upload a file from a local path (used for optimized images)
     */
    protected function uploadFromPath(string $localPath, string $folder, string $filename): string
    {
        $bunnyActive = $this->isBunnyActive();

        if ($bunnyActive) {
            $basePath = $this->getBunnyBasePath();
            $directory = $basePath.'/'.$folder;
            $fullPath = $directory.'/'.$filename;

            // Read file contents and upload
            $contents = file_get_contents($localPath);
            Storage::disk('bunny')->put($fullPath, $contents);

            // Clean up temp file
            @unlink($localPath);

            return $fullPath;
        } else {
            // Local storage - use 'public' disk
            // Ensure folder exists in the public disk
            if (! Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder);
            }

            // Move temp file to storage using stream to avoid memory issues with large files
            // or use putFile if moving from a path that isn't a stream
            // Since we have a local path, we can just read it and put it to the public disk
            Storage::disk('public')->put($folder.'/'.$filename, file_get_contents($localPath));

            // Clean up temp file
            @unlink($localPath);

            return $folder.'/'.$filename;
        }
    }

    /**
     * Delete a file from the configured storage.
     *
     * @param  string|null  $path  The file path to delete
     * @return bool Whether the file was deleted
     */
    public function delete(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        $disk = $this->getStorageDisk();

        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }

    /**
     * Replace an old file with a new one.
     * Deletes the old file and uploads the new one.
     *
     * @param  UploadedFile  $file  The new file to upload
     * @param  string  $folder  The folder path
     * @param  string|null  $oldPath  The old file path to delete
     * @return string The new file path
     */
    public function replace(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        // Delete old file if exists
        $this->delete($oldPath);

        // Upload new file
        return $this->upload($file, $folder);
    }

    /**
     * Get the full URL for a stored file.
     *
     * @param  string|null  $path  The file path
     * @return string|null The full URL
     */
    public function getUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        // Check if it's already a full URL
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        if ($this->isBunnyActive()) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');

            return $pullZone.'/'.ltrim($path, '/');
        }

        // Use 'public' disk to generate URL
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($path);
    }

    /**
     * Check if BunnyCDN is active.
     */
    public function isBunnyActive(): bool
    {
        return (bool) Setting::get('bunny_active', false);
    }

    /**
     * Get the configured storage disk name.
     */
    public function getStorageDisk(): string
    {
        return $this->isBunnyActive() ? 'bunny' : 'public';
    }

    /**
     * Get the Bunny base path from settings.
     */
    public function getBunnyBasePath(): string
    {
        return trim(Setting::get('bunny_base_path', '/uploads/'), '/');
    }

    /**
     * Get allowed image types from settings.
     * Configured via Admin Panel -> Settings.php
     */
    public function getAllowedImageTypes(): string
    {
        return Setting::get('allowed_image_types') ?? '';
    }

    /**
     * Get allowed file types from settings.
     * Configured via Admin Panel -> Settings.php
     */
    public function getAllowedFileTypes(): string
    {
        return Setting::get('allowed_file_types') ?? '';
    }

    /**
     * Get max image size in KB from settings.
     * Configured via Admin Panel -> Settings.php
     */
    public function getMaxImageSize(): int
    {
        return (int) (Setting::get('max_image_size') ?? 10240); // 10MB fallback
    }

    /**
     * Get max file size in KB from settings.
     * Configured via Admin Panel -> Settings.php
     */
    public function getMaxFileSize(): int
    {
        return (int) (Setting::get('max_file_size') ?? 51200); // 50MB fallback
    }

    /**
     * Copy an existing file to a new location.
     *
     * @param  string  $path  The existing file path
     * @param  string  $folder  The destination folder path
     * @return string The new file path
     */
    public function copy(string $path, string $folder): string
    {
        $disk = $this->getStorageDisk();

        // Si el archivo no existe, no lanzamos error, simplemente devolvemos la ruta original.
        // Esto previene fallos si la imagen/archivo original fue borrado del servidor.
        if (! Storage::disk($disk)->exists($path)) {
            return $path;
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = Str::random(20).'_'.time().'.'.$extension;

        $bunnyActive = $this->isBunnyActive();
        if ($bunnyActive) {
            $basePath = $this->getBunnyBasePath();
            $directory = $basePath.'/'.$folder;
            $newPath = $directory.'/'.$filename;
        } else {
            $newPath = $folder.'/'.$filename;
        }

        Storage::disk($disk)->copy($path, $newPath);

        return $newPath;
    }
}
