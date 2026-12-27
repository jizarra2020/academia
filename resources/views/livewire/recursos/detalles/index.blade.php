<div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

        /* Changelog Markdown Styles */
        .prose h1, .prose h2, .prose h3, .prose h4 {
            color: #ffc800;
            font-weight: 700;
            margin-top: 1.5em;
            margin-bottom: 0.5em;
        }
        .prose h1 { font-size: 1.5em; }
        .prose h2 { font-size: 1.25em; }
        .prose h3 { font-size: 1.1em; }
        .prose h4 { font-size: 1em; }
        .prose ul, .prose ol {
            margin-left: 1.5rem;
            margin-top: 0.5em;
            margin-bottom: 0.5em;
        }
        .prose ul { list-style-type: disc; }
        .prose ol { list-style-type: decimal; }
        .prose li {
            margin-bottom: 0.25em;
            color: #cbd5e1;
        }
        .prose p {
            margin-bottom: 0.75em;
            line-height: 1.6;
            color: #94a3b8;
        }
        .prose strong {
            color: #fff;
            font-weight: 600;
        }
        .prose code {
            background: #0f172a;
            padding: 0.2em 0.4em;
            border-radius: 0.25rem;
            font-size: 0.9em;
            color: #fbbf24;
            border: 1px solid #334155;
        }
        .prose pre {
            background: #0f172a;
            padding: 1em;
            border-radius: 0.5rem;
            overflow-x: auto;
            border: 1px solid #334155;
        }
        .prose pre code {
            background: transparent;
            padding: 0;
            border: none;
        }
        .prose a {
            color: #ffc800;
            text-decoration: underline;
        }
        .prose a:hover {
            color: #ffd84d;
        }
        .prose blockquote {
            border-left: 4px solid #ffc800;
            padding-left: 1rem;
            color: #94a3b8;
            font-style: italic;
            margin: 1em 0;
        }
        .prose hr {
            border-color: #334155;
            margin: 2em 0;
        }
    </style>
    <div class="max-w-7xl mx-auto">
        <nav class="flex mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-[#ffc800] transition-colors" wire:navigate>Inicio</a></li>
                <li><ion-icon wire:ignore name="chevron-forward" class="text-xs"></ion-icon></li>
                <li><a href="{{ route('recursos.index') }}" class="hover:text-[#ffc800] transition-colors" wire:navigate>Biblioteca</a></li>
                <li><ion-icon wire:ignore name="chevron-forward" class="text-xs"></ion-icon></li>
                <li class="text-white font-medium">{{ $resource->title }}</li>
            </ol>
        </nav>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                @include('livewire.recursos.detalles.header')
                <div class="bg-[#000000] border border-gray-700 rounded-2xl p-6 md:p-8 shadow-lg">
                    <div class="rich-content max-w-none text-sm text-gray-400">
                        @include('livewire.recursos.detalles.description')
                        @include('livewire.recursos.detalles.videos')
                        @include('livewire.recursos.detalles.changelog')
                        @include('livewire.recursos.detalles.download')
                    </div>
                    <div class="mt-8 pt-6 border-t border-dashed border-gray-700 text-xs text-gray-500 text-center flex items-center justify-center gap-2">
                        <ion-icon wire:ignore name="shield-checkmark" class="text-[#ffc800]"></ion-icon>
                        Producto distribuido bajo licencia <strong>GPL v3</strong>. 100% legal y seguro.
                    </div>
                </div>
            </div>
            <div class="lg:col-span-1 space-y-6">
                @include('livewire.recursos.detalles.sidebar')
                @include('livewire.recursos.detalles.similar')
                </div>
            </div>
        </div>
        <div class="mt-12 bg-red-600 text-white text-[11px] py-4 rounded-xl text-center px-4 font-semibold shadow-lg mx-auto max-w-4xl opacity-90">
            <p><i class="fa-solid fa-triangle-exclamation mr-1"></i> No ofrecemos ningún servicio adicional propio del autor, como personalización de productos o claves de licencia. No estamos afiliados con desarrolladores externos.</p>
        </div>
    </div>
</div>
