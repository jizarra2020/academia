<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UploadSettingsFileController extends Controller
{
    public function upload(Request $request)
    {
        try {
            // Log incoming request
            Log::info('Upload request received', [
                'has_file' => $request->hasFile('file'),
                'type' => $request->input('type'),
                'all_files' => $request->allFiles(),
            ]);

            $allowedTypes = Setting::get('allowed_image_types', 'jpg,jpeg,png,webp,svg,gif,avif');

            $request->validate([
                'file' => 'required|file|mimes:'.$allowedTypes.'|max:2048',
                'type' => 'required|in:site_logo,site_favicon,site_social_image',
            ]);

            $type = $request->input('type');
            $file = $request->file('file');

            // Detectar si Bunny está activo
            $bunnyActive = (bool) Setting::get('bunny_active', false);
            $disk = $bunnyActive ? 'bunny' : 'public';

            Log::info('Upload settings file', [
                'type' => $type,
                'bunny_active' => $bunnyActive,
                'disk' => $disk,
                'file_original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
            ]);

            // Delete old file if exists
            // We need to fetch the OLD path from the database BEFORE we overwrite it
            $oldPath = Setting::get($type);

            // Generate NEW unique filename to bust cache (e.g., 1734739200_site_logo.png)
            $filename = time().'_'.$type.'.'.$file->extension();

            // Perform Deletion of Old File
            if ($oldPath) {
                // Remove the URL part if it's there to get the relative path for storage deletion
                // However, our code stores the relative path in the DB settings, so it should be fine.
                // But just in case Bunny URL is stored, we might want to handle it.
                // Current implementation stores relative path: "uploads/filename.png" or just "filename.png" depending on disk.

                // Let's check both disks just to be safe, or check the current active disk?
                // Best practice: Check the disk where it was likely stored.

                // Try deleting from current disk
                if (Storage::disk($disk)->exists($oldPath)) {
                    Storage::disk($disk)->delete($oldPath);
                    Log::info('Deleted old file', ['path' => $oldPath, 'disk' => $disk]);
                }
                // Fallback: If switched from local to bunny or vice versa, the file might exist on the OTHER disk.
                // It's safer to try cleaning up.
                elseif (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                    Log::info('Deleted old file from public disk', ['path' => $oldPath]);
                }
            }

            if ($bunnyActive) {
                // Bunny CDN - respetar el base_path configurado
                $basePath = trim(Setting::get('bunny_base_path', '/uploads/'), '/');
                $path = $basePath.'/'.$filename;

                try {
                    // Leer el contenido del archivo temporal (usar getPathname en lugar de getRealPath para Windows)
                    $contents = file_get_contents($file->getPathname());

                    if ($contents === false) {
                        throw new \Exception('No se pudo leer el archivo temporal');
                    }

                    // Subir a Bunny CDN
                    Storage::disk('bunny')->put($path, $contents);

                    // Generar URL de Bunny
                    $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');
                    $url = $pullZone.'/'.$path;

                    Log::info('File uploaded to Bunny CDN', [
                        'path' => $path,
                        'url' => $url,
                        'file_size' => strlen($contents),
                    ]);
                } catch (\Exception $e) {
                    Log::error('Bunny CDN upload failed, falling back to local storage', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);

                    // Fallback a storage local si Bunny falla
                    $bunnyActive = false;
                    $disk = 'public';
                    $path = 'uploads/'.$filename;
                    $contents = file_get_contents($file->getPathname());
                    Storage::disk('public')->put($path, $contents);
                    $url = Storage::url($path);

                    Log::warning('File saved to local storage as fallback', [
                        'path' => $path,
                        'url' => $url,
                    ]);
                }
            } else {
                // Storage local - usar put() en lugar de storeAs() para evitar problemas con getRealPath() en Windows
                $path = 'uploads/'.$filename;

                // Leer el contenido del archivo temporal
                $contents = file_get_contents($file->getPathname());
                Storage::disk('public')->put($path, $contents);

                $url = Storage::url($path);

                Log::info('File stored locally', [
                    'path' => $path,
                    'url' => $url,
                    'full_path' => Storage::disk('public')->path($path),
                    'file_size' => strlen($contents),
                ]);
            }

            // Save to settings
            Setting::set($type, $path, 'general');

            Log::info('File uploaded successfully', [
                'path' => $path,
                'url' => $url,
            ]);

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => $url,
                'disk' => $disk,
            ]);

        } catch (ValidationException $e) {
            Log::error('Validation error', [
                'errors' => $e->errors(),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Error de validación: '.$e->getMessage(),
                'details' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            Log::error('Upload error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Error al subir archivo: '.$e->getMessage(),
            ], 500);
        }
    }
}
