@extends('layouts.partner')

@section('title', 'Mis Prompts')

@section('content')
    <style>
        div.prompt-card:hover img.cover-img {
            transform: scale(1.05);
        }
    </style>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Prompts</h1>
            <p class="text-gray-400 text-sm">Gestiona y monetiza tus prompts de IA.</p>
        </div>
        <button onclick="openCreatePromptModal()" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
            <ion-icon name="add-circle"></ion-icon>
            Crear Nuevo Prompt
        </button>
    </div>
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-dark-card border border-dark-border p-4 rounded-xl">
        <div class="relative w-full sm:w-auto">
            <ion-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" placeholder="Buscar prompt..." class="w-full sm:w-64 pl-10 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
            <button class="px-4 py-2 text-xs font-bold bg-dark-bg border border-gold-400 text-gold-400 rounded-lg whitespace-nowrap">Todos ({{ $prompts->total() }})</button>
            @foreach($aiModels as $model)
            <button class="px-4 py-2 text-xs font-bold bg-dark-bg border border-dark-border text-gray-400 hover:text-white rounded-lg whitespace-nowrap transition-colors">{{ $model->name }}</button>
            @endforeach
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
        @forelse($prompts as $prompt)
        @php
            $modelColors = [
                'midjourney' => 'blue',
                'chatgpt' => 'green',
                'gpt' => 'green',
                'stable' => 'purple',
                'dall' => 'pink',
                'claude' => 'orange',
                'gemini' => 'cyan',
            ];
            $modelName = strtolower($prompt->aiModel->name ?? '');
            $color = 'blue';
            foreach($modelColors as $key => $c) {
                if(str_contains($modelName, $key)) {
                    $color = $c;
                    break;
                }
            }
        @endphp
        <div class="prompt-card group bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all hover:shadow-xl hover:shadow-gold-400/5 cursor-pointer" onclick="window.location.href='{{ route('partner.prompts.edit', $prompt->slug) }}'">
            <div class="relative h-48 bg-gray-800 overflow-hidden">
                @if($prompt->image_url)
                <img src="{{ $prompt->image_url }}" class="cover-img w-full h-full object-cover transition-transform duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-{{ $color }}-900/50 to-dark-bg">
                    <ion-icon name="terminal" class="text-6xl text-{{ $color }}-500 opacity-50"></ion-icon>
                </div>
                @endif
                <div class="absolute top-3 left-3">
                    <span class="bg-{{ $color }}-600/90 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded shadow-lg uppercase tracking-wide">{{ $prompt->aiModel->name ?? 'AI' }}</span>
                </div>
                @if($prompt->status !== 'published')
                <div class="absolute top-3 right-3">
                    <span class="bg-{{ $prompt->status_badge['color'] }}-500 text-black text-[10px] font-bold px-2 py-1 rounded uppercase">{{ $prompt->status_badge['text'] }}</span>
                </div>
                @endif
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                    <span class="bg-gold-400 text-black px-4 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform">Editar Prompt</span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="font-bold text-white text-lg mb-2 line-clamp-1 group-hover:text-gold-400 transition-colors">{{ $prompt->title }}</h3>
                <div class="flex items-center gap-4 text-xs text-gray-400 mb-4">
                    <span class="flex items-center gap-1"><ion-icon name="eye"></ion-icon> {{ number_format($prompt->usage_count) }} Vistas</span>
                    <span class="flex items-center gap-1"><ion-icon name="copy"></ion-icon> 0 Copias</span>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-dark-border">
                    @if($prompt->price > 0)
                    <span class="text-green-400 font-bold">${{ number_format($prompt->price, 2) }}</span>
                    @else
                    <span class="text-gray-400 font-bold text-sm border border-gray-600 px-2 py-1 rounded">Gratis</span>
                    @endif
                    <p class="text-xs text-gray-500">{{ $prompt->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-500">
            <ion-icon name="terminal-outline" class="text-6xl mb-4"></ion-icon>
            <p>No tienes prompts creados aún.</p>
            <button onclick="openCreatePromptModal()" class="mt-4 px-4 py-2 bg-gold-400 text-black rounded-lg font-bold text-sm hover:bg-gold-500 transition-colors">
                Crear tu primer prompt
            </button>
        </div>
        @endforelse

        <div onclick="openCreatePromptModal()" class="group border-2 border-dashed border-dark-border rounded-xl flex flex-col items-center justify-center p-8 cursor-pointer hover:border-gold-400 hover:bg-dark-card/30 transition-all h-full min-h-[300px]">
            <div class="w-16 h-16 rounded-full bg-dark-card border border-dark-border flex items-center justify-center mb-4 group-hover:scale-110 transition-transform group-hover:border-gold-400">
                <ion-icon name="add" class="text-3xl text-gray-400 group-hover:text-gold-400 transition-colors"></ion-icon>
            </div>
            <h3 class="font-bold text-gray-400 group-hover:text-white transition-colors">Crear Nuevo Prompt</h3>
            <p class="text-xs text-gray-600 mt-2 text-center group-hover:text-gray-400">Comparte tu magia con el mundo.</p>
        </div>
    </div>
    
    <div class="mt-6">
        {{ $prompts->links() }}
    </div>
    
    
    <div id="create-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" onclick="closeCreatePromptModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-dark-card border border-dark-border rounded-2xl p-8 w-full max-w-md shadow-2xl relative translate-y-10 opacity-0 transition-all duration-300" id="create-modal-panel">
                <button onclick="closeCreatePromptModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white"><ion-icon name="close" class="text-xl"></ion-icon></button>
                <h2 class="text-2xl font-bold text-white mb-2">Nuevo Prompt 🎨</h2>
                <p class="text-gray-400 text-sm mb-6">Comienza definiendo lo básico de tu prompt.</p>
                <form action="{{ route('partner.prompts.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre del Prompt</label>
                            <input type="text" name="title" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej. Retrato Realista 8K..." autofocus required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Modelo de IA</label>
                            <select name="ai_model_id" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors appearance-none" required>
                                <option value="" disabled selected>Selecciona un modelo...</option>
                                @foreach($aiModels as $model)
                                <option value="{{ $model->id }}">{{ $model->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="closeCreatePromptModal()" class="flex-1 py-3 rounded-xl border border-dark-border text-gray-400 font-bold hover:bg-dark-bg hover:text-white transition-all">Cancelar</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-gold-400 text-black font-bold hover:bg-gold-500 hover:scale-[1.02] transition-all shadow-lg shadow-gold-400/20">Crear Prompt</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
         function openCreatePromptModal() {
            const modal = document.getElementById('create-modal');
            const panel = document.getElementById('create-modal-panel');
            modal.classList.remove('hidden');
            setTimeout(() => {
                panel.classList.remove('translate-y-10', 'opacity-0');
            }, 10);
        }
        function closeCreatePromptModal() {
            const modal = document.getElementById('create-modal');
            const panel = document.getElementById('create-modal-panel');
            panel.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    </script>
@endsection
