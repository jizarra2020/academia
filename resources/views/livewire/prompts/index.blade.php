<div class="relative min-h-screen bg-dark-bg" x-data="{ mobileFiltersOpen: false }">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mobile-filter-panel {
            transition: transform 0.3s ease-in-out;
        }
        /* Ocultar scrollbar pero mantener funcionalidad */
        .hide-scroll::-webkit-scrollbar {
            display: none;
        }
        .hide-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: {
                            400: '#ffc800',
                            500: '#e6b400',
                            600: '#cca000',
                        },
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            hover: '#334155',
                            border: '#334155'
                        },
                        ai: {
                            chatgpt: '#10a37f',
                            midjourney: '#3b82f6',
                            stable: '#8b5cf6',
                            claude: '#d97706'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>


    <button
        @click="mobileFiltersOpen = true"
        class="lg:hidden fixed bottom-6 right-6 z-40 w-14 h-14 bg-gradient-to-br from-gold-500 to-gold-600 rounded-full shadow-lg flex items-center justify-center text-black hover:from-gold-400 hover:to-gold-500 transition-all duration-300 hover:scale-110 active:scale-95"
        aria-label="Abrir filtros"
    >
        <ion-icon wire:ignore name="options" class="text-2xl"></ion-icon>
    </button>


    <div
        x-show="mobileFiltersOpen"
        x-transition:enter="transition-opacity duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileFiltersOpen = false"
        class="lg:hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-40"
    ></div>


    <div
        x-show="mobileFiltersOpen"
        x-transition:enter="transition-transform duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="lg:hidden fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-dark-bg z-50 overflow-y-auto mobile-filter-panel shadow-2xl"
    >
        <div class="sticky top-0 bg-dark-bg border-b border-dark-border p-4 flex items-center justify-between z-10">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="options" class="text-gold-400"></ion-icon>
                Filtros
            </h2>
            <button
                @click="mobileFiltersOpen = false"
                class="w-10 h-10 rounded-full bg-dark-card flex items-center justify-center text-gray-400 hover:text-white hover:bg-dark-hover transition-colors"
            >
                <ion-icon wire:ignore name="close" class="text-xl"></ion-icon>
            </button>
        </div>

        <div class="p-4 space-y-6">
            <div class="bg-dark-card border border-dark-border rounded-xl p-5">
                <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                    <ion-icon wire:ignore name="hardware-chip-outline" class="text-gold-400"></ion-icon> Modelo IA
                </h3>
                <div class="space-y-3">
                    @foreach($aiModels as $model)
                    <label class="flex items-center gap-3 cursor-pointer group" wire:key="mobile-model-{{ $model->id }}">
                        <input type="checkbox" wire:model.live="selectedModels" value="{{ $model->id }}" class="w-4 h-4 rounded border-gray-600 bg-dark-bg text-gold-400 focus:ring-gold-400/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-ai-{{ $model->slug }}"></span> {{ $model->name }}
                        </span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="bg-dark-card border border-dark-border rounded-xl p-5">
                <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                    <ion-icon wire:ignore name="grid-outline" class="text-gold-400"></ion-icon> Tipo de Uso
                </h3>
                <div class="space-y-3">
                    @foreach($categories as $cat)
                    <label class="flex items-center gap-3 cursor-pointer group" wire:key="mobile-cat-{{ $cat->id }}">
                        <input type="checkbox" wire:model.live="selectedCategories" value="{{ $cat->id }}" class="w-4 h-4 rounded border-gray-600 bg-dark-bg text-gold-400 focus:ring-gold-400/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $cat->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <button
                @click="mobileFiltersOpen = false"
                class="w-full py-3 bg-gradient-to-r from-gold-500 to-gold-600 text-black font-bold rounded-xl hover:from-gold-400 hover:to-gold-500 transition-all"
            >
                Aplicar Filtros
            </button>

            <div class="bg-gradient-to-br from-purple-900 to-indigo-900 rounded-xl p-5 text-white text-center border border-purple-500/30">
                <div class="mb-3 flex justify-center">
                    <ion-icon wire:ignore name="infinite" class="text-4xl text-purple-300"></ion-icon>
                </div>
                <h4 class="font-bold text-lg leading-tight mb-2">Generador de Prompts</h4>
                <p class="text-xs font-medium opacity-80 mb-4">Usa nuestra herramienta para refinar tus ideas automáticamente.</p>
                <button class="w-full py-2 bg-white text-purple-900 text-xs font-bold rounded-lg hover:bg-purple-100 transition-colors">Probar Beta</button>
            </div>
        </div>
    </div>

    
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 md:py-10">


        <div class="relative bg-dark-card border border-dark-border rounded-2xl p-6 md:p-12 mb-8 md:mb-12 overflow-hidden shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gold-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-purple-500/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <span class="inline-block py-1 px-3 rounded-full bg-gold-400/10 text-gold-400 text-[10px] md:text-xs font-bold tracking-wider uppercase mb-4 border border-gold-400/20">
                    Inteligencia Artificial
                </span>
                <h1 class="text-2xl md:text-5xl font-display font-bold text-white mb-4 leading-tight">
                    Librería de <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-yellow-100">Prompts Profesionales</span>
                </h1>
                <p class="text-sm md:text-base text-gray-400 mb-8 px-4">Descubre, copia y utiliza prompts optimizados para ChatGPT, Midjourney, Stable Diffusion y más.</p>

                <div class="relative group max-w-2xl mx-auto">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <ion-icon wire:ignore name="sparkles" class="text-gold-400 text-lg"></ion-icon>
                    </div>
                    <input
                        wire:model.live.debounce.300ms="search"
                        type="text"
                        class="w-full bg-dark-bg border border-gray-700 text-white rounded-xl py-3 md:py-4 pl-12 pr-28 md:pr-32 focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-all shadow-lg placeholder-gray-500 text-sm md:text-base"
                        placeholder="Ej: 'Logo minimalista'..."
                    >
                    <button class="absolute right-1.5 top-1.5 bottom-1.5 bg-gold-400 hover:bg-gold-500 text-black font-bold px-4 md:px-6 rounded-lg transition-colors text-xs md:text-sm">
                        Buscar
                    </button>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 items-start">

            <aside class="hidden lg:block w-64 flex-shrink-0 space-y-6">
                <div class="bg-dark-card border border-dark-border rounded-xl p-5">
                    <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                        <ion-icon wire:ignore name="hardware-chip-outline" class="text-gold-400"></ion-icon> Modelo IA
                    </h3>
                    <div class="space-y-3">
                        @foreach($aiModels as $model)
                        <label class="flex items-center gap-3 cursor-pointer group" wire:key="model-{{ $model->id }}">
                            <input type="checkbox" wire:model.live="selectedModels" value="{{ $model->id }}" class="w-4 h-4 rounded border-gray-600 bg-dark-bg text-gold-400 focus:ring-gold-400/50">
                            <span class="text-sm text-gray-300 group-hover:text-white transition-colors flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-ai-{{ $model->slug }}"></span> {{ $model->name }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="bg-dark-card border border-dark-border rounded-xl p-5">
                    <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                        <ion-icon wire:ignore name="grid-outline" class="text-gold-400"></ion-icon> Tipo de Uso
                    </h3>
                    <div class="space-y-3">
                        @foreach($categories as $cat)
                        <label class="flex items-center gap-3 cursor-pointer group" wire:key="cat-{{ $cat->id }}">
                            <input type="checkbox" wire:model.live="selectedCategories" value="{{ $cat->id }}" class="w-4 h-4 rounded border-gray-600 bg-dark-bg text-gold-400 focus:ring-gold-400/50">
                            <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $cat->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-900 to-indigo-900 rounded-xl p-5 text-white text-center border border-purple-500/30">
                    <div class="mb-3 flex justify-center">
                        <ion-icon wire:ignore name="infinite" class="text-4xl text-purple-300"></ion-icon>
                    </div>
                    <h4 class="font-bold text-lg leading-tight mb-2">Generador de Prompts</h4>
                    <p class="text-xs font-medium opacity-80 mb-4">Usa nuestra herramienta para refinar tus ideas automáticamente.</p>
                    <button class="w-full py-2 bg-white text-purple-900 text-xs font-bold rounded-lg hover:bg-purple-100 transition-colors">Probar Beta</button>
                </div>
            </aside>

            <div class="flex-1 w-full pb-24 lg:pb-0">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div class="flex gap-2 overflow-x-auto hide-scroll pb-2 -mx-4 px-4 md:mx-0 md:px-0">
                        <button wire:click="setTab('all')" class="px-4 py-2 rounded-full {{ $activeTab === 'all' ? 'bg-gold-400 text-black shadow-lg shadow-gold-400/20' : 'bg-dark-card border border-gray-700 text-gray-300 hover:text-white' }} text-xs font-bold whitespace-nowrap transition-all flex items-center gap-1.5">
                            <ion-icon wire:ignore name="apps-outline"></ion-icon>
                            Todos
                        </button>
                        @foreach($outputTypes as $type)
                            @php $typeInfo = $this->getTypeInfo($type); @endphp
                            <button wire:click="setTab('{{ $type }}')" class="px-4 py-2 rounded-full {{ $activeTab === $type ? 'bg-gold-400 text-black shadow-lg shadow-gold-400/20' : 'bg-dark-card border border-gray-700 text-gray-300 hover:text-white' }} text-xs font-medium whitespace-nowrap transition-all flex items-center gap-1.5">
                                <ion-icon wire:ignore name="{{ $typeInfo['icon'] }}"></ion-icon>
                                {{ $typeInfo['name'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-end">
                        <select wire:model.live="sort" class="w-full md:w-auto bg-dark-card border border-dark-border text-xs rounded-lg px-3 py-2.5 text-gray-300 focus:border-gold-400 focus:outline-none appearance-none cursor-pointer">
                            <option value="popular">Más Populares</option>
                            <option value="recent">Más Recientes</option>
                            <option value="rated">Mejor Valorados</option>
                        </select>
                    </div>
                </div>


                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 md:gap-6">
                    @forelse($prompts as $prompt)
                    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all group flex flex-col h-full hover:shadow-2xl hover:shadow-gold-400/5">
                        <div class="h-44 md:h-48 bg-gray-800 relative overflow-hidden flex items-center justify-center">
                            @if($prompt->image_path)
                                <img src="{{ $prompt->image_url }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $prompt->title }}">
                            @else
                                <div class="text-6xl text-ai-{{ $prompt->aiModel->slug ?? 'default' }} opacity-30 group-hover:opacity-60 group-hover:scale-110 transition-all duration-500">
                                    @if(Str::contains($prompt->aiModel->slug ?? '', 'chatgpt')) <ion-icon wire:ignore name="chatbubbles"></ion-icon>
                                    @elseif(Str::contains($prompt->aiModel->slug ?? '', 'code')) <ion-icon wire:ignore name="code-slash"></ion-icon>
                                    @elseif(Str::contains($prompt->aiModel->slug ?? '', 'image')) <ion-icon wire:ignore name="image"></ion-icon>
                                    @else <ion-icon wire:ignore name="sparkles"></ion-icon> @endif
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex flex-wrap gap-2">
                                <span class="bg-black/60 backdrop-blur-md text-white text-[9px] font-bold px-2 py-1 rounded border border-white/10 uppercase tracking-wide">
                                    {{ $prompt->aiModel->name ?? 'AI' }}
                                </span>
                                @if($prompt->price > 0)
                                    <span class="bg-gold-400 text-black text-[9px] font-bold px-2 py-1 rounded shadow-lg">
                                        {{ $prompt->price_display }}
                                    </span>
                                @else
                                    <span class="bg-green-500 text-white text-[9px] font-bold px-2 py-1 rounded shadow-lg">
                                        Gratis
                                    </span>
                                @endif
                            </div>

                            <button class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/50 hover:bg-gold-400 hover:text-black text-white flex items-center justify-center backdrop-blur-sm transition-all opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0">
                                <ion-icon wire:ignore name="heart-outline"></ion-icon>
                            </button>
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-[9px] font-bold text-purple-400 bg-purple-400/10 px-2 py-0.5 rounded uppercase tracking-tighter">{{ $prompt->category->name ?? 'General' }}</span>
                            </div>
                            <a href="{{ route('prompts.show', ['slug' => $prompt->slug]) }}" class="text-sm md:text-base font-bold text-white mb-2 line-clamp-1 group-hover:text-gold-400 transition-colors block">
                                {{ $prompt->title }}
                            </a>
                            <p class="text-[11px] md:text-xs text-gray-400 line-clamp-2 mb-4 flex-1">
                                "{{ Str::limit($prompt->prompt_text, 100) }}"
                            </p>

                            <div class="flex items-center justify-between pt-4 border-t border-dark-border mt-auto">
                                <div class="flex items-center gap-3 text-[10px] text-gray-500">
                                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="copy-outline"></ion-icon> {{ $prompt->usage_count }}</span>
                                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="heart-outline"></ion-icon> {{ rand(10, 500) }}</span>
                                </div>
                                <a href="{{ route('prompts.show', ['slug' => $prompt->slug]) }}" class="px-3 py-1.5 bg-dark-hover hover:bg-gold-400 hover:text-black text-white text-[10px] font-bold rounded-lg transition-all border border-gray-600 hover:border-gold-400">
                                    Ver Detalle
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-20 bg-dark-card border border-dark-border rounded-2xl">
                        <ion-icon wire:ignore name="search-outline" class="text-5xl mb-4 text-gray-600"></ion-icon>
                        <p class="text-gray-400 font-medium">No se encontraron prompts que coincidan con tu búsqueda.</p>
                        <button wire:click="$set('search', '')" class="mt-4 text-gold-400 text-sm font-bold hover:underline">Limpiar filtros</button>
                    </div>
                    @endforelse
                </div>

                <div class="mt-12">
                    {{ $prompts->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
