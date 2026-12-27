<?php

namespace App\Livewire\Pages;

use App\Models\CoursePackage;
use Livewire\Component;

class PackageShow extends Component
{
    public CoursePackage $package;

    public function mount(string $slug): void
    {
        $this->package = CoursePackage::with([
            'courses' => fn ($query) => $query->where('courses.status', 'published')->with('category'),
            'user',
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.pages.package-show', [
            'package' => $this->package,
            'courses' => $this->package->courses,
            'instructor' => $this->package->user,
        ])->extends('layouts.app', [
            'title' => $this->package->title.' - Paquete de Cursos',
        ])->section('content');
    }
}
