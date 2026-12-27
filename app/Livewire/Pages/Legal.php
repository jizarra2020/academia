<?php

namespace App\Livewire\Pages;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

// #[Layout('components.layouts.app')] // Removed to use extends()
class Legal extends Component
{
    public $title;

    public $content;

    public $type;

    public function mount($type)
    {
        $this->type = $type;
        $this->loadPolicy();
    }

    public function loadPolicy()
    {
        $policies = [
            'privacidad' => [
                'key' => 'policy_privacy',
                'title' => 'Política de Privacidad',
            ],
            'terminos' => [
                'key' => 'policy_terms',
                'title' => 'Términos de Servicio',
            ],
            'reembolso' => [
                'key' => 'policy_refund',
                'title' => 'Política de Reembolso',
            ],
            'socios' => [
                'key' => 'policy_partners',
                'title' => 'Política de Socios',
            ],
        ];

        if (! array_key_exists($this->type, $policies)) {
            abort(404);
        }

        $policy = $policies[$this->type];
        $this->title = $policy['title'];
        $this->content = Setting::get($policy['key']) ?? '<p class="text-gray-500">Contenido no disponible.</p>';
    }

    #[Title('Políticas Legales')]
    public function render()
    {
        return view('livewire.pages.legal')->extends('layouts.app')->section('content');
    }
}
