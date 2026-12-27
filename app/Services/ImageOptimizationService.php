<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

/**
 * Image Optimization Service
 *
 * Converts uploaded images to AVIF format for optimal compression.
 * Falls back to WebP if AVIF is not supported.
 */
class ImageOptimizationService
{
    /**
     * Supported input formats for conversion
     */
    protected array $convertibleFormats = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp'];

    /**
     * Formats that should not be converted
     */
    protected array $skipFormats = ['avif', 'svg', 'ico'];

    /**
     * Convert an uploaded image to AVIF format.
     * Returns the path to the converted file, or the original if conversion fails/skipped.
     *
     * @param  UploadedFile  $file  The uploaded image file
     * @param  int  $quality  Quality for AVIF (1-100, recommended: 60-80)
     * @return array ['file' => UploadedFile|string, 'extension' => string, 'converted' => bool]
     */
    public function optimize(UploadedFile $file, int $quality = 70): array
    {
        $originalExtension = strtolower($file->getClientOriginalExtension());

        // Skip if already AVIF or non-convertible format
        if (in_array($originalExtension, $this->skipFormats)) {
            return [
                'file' => $file,
                'extension' => $originalExtension,
                'converted' => false,
            ];
        }

        // Skip if not a convertible format
        if (! in_array($originalExtension, $this->convertibleFormats)) {
            return [
                'file' => $file,
                'extension' => $originalExtension,
                'converted' => false,
            ];
        }

        try {
            // Try AVIF first, fall back to WebP
            $result = $this->convertToAvif($file, $quality);

            if ($result) {
                return [
                    'file' => $result,
                    'extension' => 'avif',
                    'converted' => true,
                ];
            }

            // Fallback to WebP if AVIF fails
            $result = $this->convertToWebp($file, $quality);

            if ($result) {
                return [
                    'file' => $result,
                    'extension' => 'webp',
                    'converted' => true,
                ];
            }

        } catch (\Exception $e) {
            Log::warning('Image optimization failed: '.$e->getMessage());
        }

        // Return original if all conversions fail
        return [
            'file' => $file,
            'extension' => $originalExtension,
            'converted' => false,
        ];
    }

    /**
     * Convert image to AVIF format using GD
     */
    protected function convertToAvif(UploadedFile $file, int $quality): ?string
    {
        if (! function_exists('imageavif')) {
            return null;
        }

        $image = $this->createImageFromFile($file);

        if (! $image) {
            return null;
        }

        // Create temp file for AVIF
        $tempPath = sys_get_temp_dir().'/'.uniqid('avif_').'.avif';

        // Preserve transparency for PNG/WebP
        imagealphablending($image, true);
        imagesavealpha($image, true);

        // Convert to AVIF
        $success = imageavif($image, $tempPath, $quality);

        imagedestroy($image);

        if ($success && file_exists($tempPath)) {
            return $tempPath;
        }

        return null;
    }

    /**
     * Convert image to WebP format using GD (fallback)
     */
    protected function convertToWebp(UploadedFile $file, int $quality): ?string
    {
        if (! function_exists('imagewebp')) {
            return null;
        }

        $image = $this->createImageFromFile($file);

        if (! $image) {
            return null;
        }

        // Create temp file for WebP
        $tempPath = sys_get_temp_dir().'/'.uniqid('webp_').'.webp';

        // Preserve transparency
        imagealphablending($image, true);
        imagesavealpha($image, true);

        // Convert to WebP
        $success = imagewebp($image, $tempPath, $quality);

        imagedestroy($image);

        if ($success && file_exists($tempPath)) {
            return $tempPath;
        }

        return null;
    }

    /**
     * Create GD image resource from uploaded file
     */
    protected function createImageFromFile(UploadedFile $file): ?\GdImage
    {
        $path = $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());

        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'gif' => @imagecreatefromgif($path),
            'webp' => @imagecreatefromwebp($path),
            'bmp' => @imagecreatefrombmp($path),
            default => null,
        };

        // Handle PNG/GIF transparency
        if ($image && in_array($extension, ['png', 'gif'])) {
            imagepalettetotruecolor($image);
        }

        return $image ?: null;
    }

    /**
     * Get the file size reduction percentage
     */
    public function getCompressionStats(int $originalSize, int $newSize): array
    {
        $reduction = $originalSize - $newSize;
        $percentage = $originalSize > 0 ? round(($reduction / $originalSize) * 100, 1) : 0;

        return [
            'original_size' => $originalSize,
            'new_size' => $newSize,
            'reduction' => $reduction,
            'percentage' => $percentage,
        ];
    }

    /**
     * Check if optimization is enabled via settings
     */
    public function isEnabled(): bool
    {
        return (bool) Setting::get('image_optimization_enabled', true);
    }

    /**
     * Get the configured quality setting
     */
    public function getQuality(): int
    {
        return (int) Setting::get('image_optimization_quality', 70);
    }
}
