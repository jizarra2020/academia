<?php

namespace App\Models;

use App\Services\FileUploadService;
use Illuminate\Database\Eloquent\Model;

class ResourceFile extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_external' => 'boolean',
    ];

    /**
     * Get the resource that owns this file.
     */
    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($file) {
            // Eliminar archivo viejo si fue cambiado
            if ($file->isDirty('file_path')) {
                $oldFile = $file->getOriginal('file_path');
                // Si había archivo viejo, y no era externo, borrarlo
                if ($oldFile && ! $file->getOriginal('is_external')) {
                    $shouldDelete = true;
                    $resource = $file->resource;
                    if ($resource && $resource->parent_id) {
                        $parentHasFile = ResourceFile::where('resource_id', $resource->parent_id)
                            ->where('file_path', $oldFile)
                            ->exists();
                        if ($parentHasFile) {
                            $shouldDelete = false;
                        }
                    }

                    if ($shouldDelete) {
                        $fileService = new FileUploadService;
                        $fileService->delete($oldFile);
                    }
                }
            }
        });

        static::deleting(function ($file) {
            if (! $file->is_external && $file->file_path) {
                $shouldDelete = true;
                $resource = $file->resource;
                if ($resource && $resource->parent_id) {
                    $parentHasFile = ResourceFile::where('resource_id', $resource->parent_id)
                        ->where('file_path', $file->file_path)
                        ->exists();
                    if ($parentHasFile) {
                        $shouldDelete = false;
                    }
                }

                if ($shouldDelete) {
                    $fileService = new FileUploadService;
                    $fileService->delete($file->file_path);
                }
            }
        });
    }
}
