    <button
        @click="mobileFiltersOpen = true"
        class="lg:hidden fixed bottom-6 right-6 z-40 w-14 h-14 bg-gradient-to-br from-gold-500 to-gold-600 rounded-full shadow-lg flex items-center justify-center text-black hover:from-gold-400 hover:to-gold-500 transition-all duration-300 hover:scale-110"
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

            <div class="bg-dark-card rounded-xl border border-dark-border p-5">
                <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                    <ion-icon wire:ignore name="layers-outline" class="text-gold-400"></ion-icon>
                    Tipo de recursos
                </h3>
                <div class="space-y-3">
                    @foreach($types as $type)
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input type="checkbox"
                                       wire:click="toggleType({{ $type->id }})"
                                       @checked(in_array($type->id, $selectedTypes))
                                       class="peer h-5 w-5 cursor-pointer appearance-none rounded border border-gray-600 bg-dark-bg checked:border-gold-400 checked:bg-gold-400 transition-all">
                                <ion-icon wire:ignore name="checkmark" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-black opacity-0 peer-checked:opacity-100 pointer-events-none text-sm font-bold"></ion-icon>
                            </div>
                            <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $type->name }}</span>
                            <span class="ml-auto text-xs text-gray-500">{{ $type->resources_count }}</span>
                        </label>
                    @endforeach
                </div>
            </div>


            <div class="bg-dark-card rounded-xl border border-dark-border p-5">
                <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                    <ion-icon wire:ignore name="grid-outline" class="text-gold-400"></ion-icon>
                    Categoría
                </h3>
                <div class="space-y-3">
                    @foreach($categories as $category)
                        <div class="space-y-2">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="checkbox"
                                           wire:click="toggleCategory({{ $category->id }})"
                                           @checked(in_array($category->id, $selectedCategories))
                                           class="peer h-5 w-5 cursor-pointer appearance-none rounded border border-gray-600 bg-dark-bg checked:border-gold-400 checked:bg-gold-400 transition-all">
                                    <ion-icon wire:ignore name="checkmark" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-black opacity-0 peer-checked:opacity-100 pointer-events-none text-sm font-bold"></ion-icon>
                                </div>
                                <span class="text-sm font-bold text-white group-hover:text-gold-400 transition-colors">{{ $category->name }}</span>
                            </label>
                            @if($category->children->count() > 0)
                                <div class="pl-8 space-y-2 border-l border-gray-700 ml-2">
                                    @foreach($category->children as $child)
                                        <label class="flex items-center gap-2 cursor-pointer group">
                                            <div class="relative flex items-center">
                                                <input type="checkbox"
                                                       wire:click="toggleCategory({{ $child->id }})"
                                                       @checked(in_array($child->id, $selectedCategories))
                                                       class="peer h-4 w-4 cursor-pointer appearance-none rounded border border-gray-600 bg-dark-bg checked:border-gold-400 checked:bg-gold-400 transition-all">
                                                <ion-icon wire:ignore name="checkmark" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-black opacity-0 peer-checked:opacity-100 pointer-events-none text-xs font-bold"></ion-icon>
                                            </div>
                                            <span class="text-xs text-gray-400 group-hover:text-white transition-colors">{{ $child->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>


            <div class="bg-dark-card rounded-xl border border-dark-border p-5">
                <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                    <ion-icon wire:ignore name="briefcase-outline" class="text-gold-400"></ion-icon>
                    Tipos de uso
                </h3>
                <div class="space-y-3">
                    @foreach($usages as $usage)
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input type="checkbox"
                                       wire:click="toggleUsage({{ $usage->id }})"
                                       @checked(in_array($usage->id, $selectedUsages))
                                       class="peer h-5 w-5 cursor-pointer appearance-none rounded border border-gray-600 bg-dark-bg checked:border-gold-400 checked:bg-gold-400 transition-all">
                                <ion-icon wire:ignore name="checkmark" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-black opacity-0 peer-checked:opacity-100 pointer-events-none text-sm font-bold"></ion-icon>
                            </div>
                            <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $usage->name }}</span>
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


            <div class="bg-gradient-to-br from-gold-600 to-gold-400 rounded-xl p-5 text-black text-center">
                <div class="mb-3 flex justify-center">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                        <ion-icon wire:ignore name="diamond" class="text-2xl text-white"></ion-icon>
                    </div>
                </div>
                <h4 class="font-bold text-lg leading-tight mb-2">Acceso Total VIP</h4>
                <p class="text-xs font-medium opacity-80 mb-4">Descargas ilimitadas de todos los recursos premium.</p>
                <a href="{{ route('vip') }}" class="block w-full py-2 bg-black text-white text-xs font-bold rounded-lg hover:bg-gray-900 transition-colors text-center">Mejorar Plan</a>
            </div>
        </div>
    </div>
