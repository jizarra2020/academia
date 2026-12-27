<div class="relative w-full" x-data="{ open: @entangle('showResults') }" @click.away="$wire.hideResults()">
    <ion-icon wire:ignore name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-gold-400 transition-colors"></ion-icon>
    <input type="text"
           wire:model.live.debounce.300ms="query"
           wire:keydown.enter="goToResults"
           @focus="if(query.length >= 2) open = true"
           placeholder="Buscar cursos, prompts, recursos..."
           class="w-full bg-dark-card border border-gray-700 text-sm rounded-full py-2.5 pl-10 pr-4 text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-all placeholder-gray-500">


    @if($showResults && $this->hasResults())
    <div class="absolute top-full left-0 right-0 mt-2 bg-dark-card border border-gray-700 rounded-xl shadow-2xl overflow-hidden z-50 max-h-96 overflow-y-auto">

        @if(!empty($results['courses']))
        <div class="px-4 py-2 border-b border-gray-700">
            <p class="text-xs font-bold text-gold-400 uppercase">Cursos</p>
        </div>
        @foreach($results['courses'] as $course)
        <a href="{{ route('courses.show', $course['slug']) }}" class="flex items-center gap-3 px-4 py-2 hover:bg-dark-hover transition-colors">
            <ion-icon wire:ignore name="school-outline" class="text-lg text-gray-400"></ion-icon>
            <span class="text-sm text-white truncate">{{ $course['title'] }}</span>
        </a>
        @endforeach
        @endif


        @if(!empty($results['prompts']))
        <div class="px-4 py-2 border-b border-gray-700 {{ !empty($results['courses']) ? 'border-t' : '' }}">
            <p class="text-xs font-bold text-gold-400 uppercase">Prompts</p>
        </div>
        @foreach($results['prompts'] as $prompt)
        <a href="{{ route('prompts.show', ['slug' => $prompt['slug'] ?? $prompt['id']]) }}" class="flex items-center gap-3 px-4 py-2 hover:bg-dark-hover transition-colors">
            <ion-icon wire:ignore name="flash-outline" class="text-lg text-gray-400"></ion-icon>
            <span class="text-sm text-white truncate">{{ $prompt['title'] }}</span>
        </a>
        @endforeach
        @endif


        @if(!empty($results['resources']))
        <div class="px-4 py-2 border-b border-gray-700 border-t">
            <p class="text-xs font-bold text-gold-400 uppercase">Recursos</p>
        </div>
        @foreach($results['resources'] as $resource)
        <a href="{{ route('resources.show', ['slug' => $resource['slug'] ?? $resource['id']]) }}" class="flex items-center gap-3 px-4 py-2 hover:bg-dark-hover transition-colors">
            <ion-icon wire:ignore name="document-outline" class="text-lg text-gray-400"></ion-icon>
            <span class="text-sm text-white truncate">{{ $resource['title'] }}</span>
        </a>
        @endforeach
        @endif


        @if(!empty($results['services']))
        <div class="px-4 py-2 border-b border-gray-700 border-t">
            <p class="text-xs font-bold text-gold-400 uppercase">Servicios</p>
        </div>
        @foreach($results['services'] as $service)
        <a href="{{ route('services.show', ['slug' => $service['slug'] ?? $service['id']]) }}" class="flex items-center gap-3 px-4 py-2 hover:bg-dark-hover transition-colors">
            <ion-icon wire:ignore name="briefcase-outline" class="text-lg text-gray-400"></ion-icon>
            <span class="text-sm text-white truncate">{{ $service['title'] }}</span>
        </a>
        @endforeach
        @endif


        @if(!empty($results['blogs']))
        <div class="px-4 py-2 border-b border-gray-700 border-t">
            <p class="text-xs font-bold text-gold-400 uppercase">Blog</p>
        </div>
        @foreach($results['blogs'] as $post)
        <a href="{{ route('blog.show', ['slug' => $post['slug'] ?? $post['id']]) }}" class="flex items-center gap-3 px-4 py-2 hover:bg-dark-hover transition-colors">
            <ion-icon wire:ignore name="newspaper-outline" class="text-lg text-gray-400"></ion-icon>
            <span class="text-sm text-white truncate">{{ $post['title'] }}</span>
        </a>
        @endforeach
        @endif


        <div class="px-4 py-3 border-t border-gray-700 bg-dark-hover/50">
            <button wire:click="goToResults" class="text-sm text-gold-400 hover:text-white transition-colors flex items-center gap-1">
                <span>Ver todos los resultados</span>
                <ion-icon wire:ignore name="arrow-forward-outline"></ion-icon>
            </button>
        </div>
    </div>
    @elseif($showResults && strlen($query) >= 2)
    <div class="absolute top-full left-0 right-0 mt-2 bg-dark-card border border-gray-700 rounded-xl shadow-2xl p-4 z-50">
        <p class="text-sm text-gray-400 text-center">No se encontraron resultados para "{{ $query }}"</p>
    </div>
    @endif
</div>
