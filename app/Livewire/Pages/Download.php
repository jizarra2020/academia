<?php

namespace App\Livewire\Pages;

use App\Models\DownloadToken;
use App\Models\ResourceFile;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Download extends Component
{
    public ?ResourceFile $file = null;

    public $resource;

    public $countdown = 15;

    public $isReady = false;

    public $downloadUrl = '';

    public $fileName = '';

    public $fileSize = '';

    public $resourceTitle = '';

    public $isExternal = false;

    public $isValid = false;

    public $errorMessage = '';

    public $tokenId = null;

    public $canSkipCountdown = false;

    public function mount($id)
    {
        $tokenString = request()->query('token');

        $file = ResourceFile::with('resource')->find($id);

        if (! $file) {
            $this->isValid = false;
            $this->errorMessage = 'El archivo solicitado no existe.';

            return;
        }

        if (! $tokenString) {
            $this->isValid = false;
            $this->errorMessage = 'No hay descargas disponibles. Por favor, accede desde la página del recurso.';

            return;
        }

        $downloadToken = DownloadToken::findValid($tokenString);

        if (! $downloadToken) {
            $this->isValid = false;
            $this->errorMessage = 'El enlace de descarga ha expirado o ya fue utilizado. Por favor, vuelve a la página del recurso.';

            return;
        }

        if ((int) $downloadToken->resource_file_id !== (int) $file->id) {
            $this->isValid = false;
            $this->errorMessage = 'El enlace de descarga no es válido para este archivo.';

            return;
        }

        $this->tokenId = $downloadToken->id;

        $this->isValid = true;
        $this->file = $file;
        $this->resource = $this->file->resource;

        $this->fileName = $this->file->file_name;
        $this->fileSize = $this->file->file_size;
        $this->resourceTitle = $this->resource->title;
        $this->isExternal = (bool) $this->file->is_external;

        // Verificar si el usuario puede saltar el countdown
        $user = Auth::user();
        if ($user && $user->canSkipCountdown()) {
            $this->canSkipCountdown = true;
            $this->countdown = 0;
            $this->isReady = true;

            // Marcar token como usado inmediatamente
            $token = DownloadToken::find($this->tokenId);
            if ($token) {
                $token->markAsUsed();
            }
        }

        // Generar URL de descarga
        if ($this->file->is_external) {
            $this->downloadUrl = $this->file->external_url;
        } else {
            $bunnyActive = Setting::get('bunny_active');
            $pullZone = rtrim(Setting::get('bunny_pull_zone') ?? '', '/');

            if ($bunnyActive && ! empty($pullZone)) {
                $this->downloadUrl = $pullZone.'/'.ltrim($this->file->file_path, '/');
            } else {
                $this->downloadUrl = asset('storage/'.$this->file->file_path);
            }
        }
    }

    public function decrementCountdown()
    {
        // Si ya puede saltar, no hacer nada
        if ($this->canSkipCountdown) {
            return;
        }

        if ($this->countdown > 0) {
            $this->countdown--;
        }

        if ($this->countdown <= 0) {
            $this->isReady = true;

            if ($this->tokenId) {
                $token = DownloadToken::find($this->tokenId);
                if ($token) {
                    $token->markAsUsed();
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.pages.download');
    }
}
