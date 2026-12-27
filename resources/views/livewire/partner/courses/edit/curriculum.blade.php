<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-white">Plan de Estudios</h2>
        <button type="button" wire:click="openModuleModal" class="bg-dark-card border border-dark-border text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-gold-400 hover:text-black transition-all">
            + Nuevo Módulo
        </button>
    </div>

    @if(count($modules) > 0)
    <div id="modules-container" class="space-y-6" x-data="sortableModules()">
        @foreach($modules as $module)
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden module-item" data-id="{{ $module['id'] }}" wire:key="module-{{ $module['id'] }}" x-data="{ open: false }">
            <div class="bg-dark-panel p-4 flex items-center justify-between cursor-pointer border-b border-dark-border select-none" @click="open = !open">
                <div class="flex items-center gap-3">
                    <ion-icon wire:ignore name="move" class="module-drag-handle text-gray-600 cursor-move transition-colors hover:text-gold-400" @click.stop></ion-icon>
                    <span class="font-bold text-white text-sm module-title">{{ $module['title'] }}</span>
                    <span class="text-xs bg-dark-bg border border-dark-border px-2 py-0.5 rounded text-gray-400 lessons-count">
                        {{ count($module['lessons']) }} {{ count($module['lessons']) == 1 ? 'Lección' : 'Lecciones' }}
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" class="p-1 text-gray-500 hover:text-white" wire:click.stop="openModuleModal({{ $module['id'] }})">
                        <ion-icon wire:ignore name="create-outline"></ion-icon>
                    </button>
                    <button type="button" class="p-1 text-gray-500 hover:text-red-500" wire:click.stop="deleteModule({{ $module['id'] }})" wire:confirm="¿Estás seguro de eliminar este módulo?">
                        <ion-icon wire:ignore name="trash-outline"></ion-icon>
                    </button>
                    <ion-icon wire:ignore name="chevron-down" class="text-gray-400 transition-transform transform" x-bind:style="open ? 'transform: rotate(0deg);' : 'transform: rotate(180deg);'"></ion-icon>
                </div>
            </div>
            
            
            <div class="bg-dark-bg/50 p-4 space-y-2" x-show="open" x-collapse x-cloak>
                <div class="lessons-container" x-data="sortableLessons({{ $module['id'] }})">
                @forelse($module['lessons'] as $lesson)
                    @php
                        $colors = ['video' => 'blue', 'text' => 'green', 'quiz' => 'purple', 'download' => 'orange'];
                        $icons = ['video' => 'play-circle', 'text' => 'document-text', 'quiz' => 'help-circle', 'download' => 'download'];
                        $color = $colors[$lesson['type']] ?? 'gray';
                        $icon = $icons[$lesson['type']] ?? 'document';
                        
                        $accessText = 'Compra'; $accessColor = 'blue';
                        if($lesson['access_level'] === 'free') { $accessText = 'Gratis'; $accessColor = 'green'; }
                        elseif(str_starts_with($lesson['access_level'] ?? '', 'plan_')) { $accessText = 'Plan'; $accessColor = 'purple'; }
                    @endphp
                    <div class="lesson-item flex items-center justify-between p-3 bg-dark-card border border-dark-border rounded-lg group hover:border-gold-400/50 transition-colors mb-2" data-id="{{ $lesson['id'] }}" wire:key="lesson-{{ $lesson['id'] }}">
                        <div class="flex items-center gap-3">
                            <div class="lesson-drag-handle cursor-grab active:cursor-grabbing text-gray-600 hover:text-gold-400 transition-colors" style="min-width: 24px;">
                                <ion-icon wire:ignore name="reorder-two" style="font-size: 20px; pointer-events: none;"></ion-icon>
                            </div>
                            <div class="lesson-icon w-8 h-8 rounded bg-{{ $color }}-500/10 text-{{ $color }}-500 flex items-center justify-center text-lg">
                                <ion-icon wire:ignore name="{{ $icon }}"></ion-icon>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white lesson-title">{{ $lesson['title'] }}</p>
                                <div class="flex items-center gap-2 text-[10px] text-gray-500">
                                    <span class="lesson-type">{{ ucfirst($lesson['type']) }}</span>
                                    <span class="w-1 h-1 rounded-full bg-gray-600"></span>
                                    <span class="text-{{ $accessColor }}-400">Acceso: {{ $accessText }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" wire:click="openLessonModal({{ $module['id'] }}, {{ $lesson['id'] }})" class="p-1 text-gray-500 hover:text-white">
                                <ion-icon wire:ignore name="create"></ion-icon>
                            </button>
                            <button type="button" wire:click="deleteLesson({{ $module['id'] }}, {{ $lesson['id'] }})" wire:confirm="¿Eliminar esta lección?" class="p-1 text-gray-500 hover:text-red-500">
                                <ion-icon wire:ignore name="trash-outline"></ion-icon>
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-center text-gray-500 py-4">Este módulo está vacío</p>
                @endforelse
                </div>
                <button type="button" wire:click="openLessonModal({{ $module['id'] }})" class="w-full py-2 border border-dashed border-dark-border text-gray-500 text-xs font-bold rounded-lg hover:border-gold-400 hover:text-gold-400 transition-colors mt-2">
                    + Añadir Contenido
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div id="empty-modules" class="bg-dark-card border border-dark-border rounded-xl p-8 text-center">
        <ion-icon wire:ignore name="layers-outline" class="text-4xl text-gray-600 mb-2"></ion-icon>
        <p class="text-gray-500 mb-4">Aún no tienes módulos creados</p>
        <button type="button" wire:click="openModuleModal" class="bg-gold-400 text-black px-4 py-2 rounded-lg text-sm font-bold hover:bg-gold-500 transition-all">
            + Crear Primer Módulo
        </button>
    </div>
    @endif

    
    @if($showModuleModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
        <div class="relative w-full max-w-md bg-dark-card border border-dark-border rounded-xl shadow-2xl p-6 animate-fade-in-up">
            <h3 class="text-xl font-bold text-white mb-4">{{ $moduleId ? 'Editar Módulo' : 'Nuevo Módulo' }}</h3>
            <div class="space-y-4" wire:submit="saveModule">
                <form wire:submit="saveModule">
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Nombre del Módulo</label>
                        <input type="text" wire:model="moduleTitle" placeholder="Ej: Introducción al tema..." class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:border-gold-400 focus:outline-none">
                        @error('moduleTitle') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" wire:click="closeModuleModal" class="px-4 py-2 text-sm font-bold text-gray-400 hover:text-white">Cancelar</button>
                        <button type="submit" class="px-4 py-2 text-sm font-bold bg-gold-400 text-black rounded-lg hover:bg-gold-500">
                            <span wire:loading.remove wire:target="saveModule">Guardar Módulo</span>
                            <span wire:loading wire:target="saveModule"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    
    @if($showLessonModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
        <div class="relative w-full max-w-2xl bg-dark-card border border-dark-border rounded-xl shadow-2xl p-6 animate-fade-in-up max-h-[90vh] overflow-y-auto">
            <h3 class="text-xl font-bold text-white mb-6">{{ $lessonId ? 'Editar Lección' : 'Nueva Lección' }}</h3>
            <form wire:submit="saveLesson" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm text-gray-400 mb-1">Título de la Lección</label>
                        <input type="text" wire:model="lessonTitle" placeholder="Ej: Configurando el entorno" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:border-gold-400 focus:outline-none">
                        @error('lessonTitle') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Tipo</label>
                        <select wire:model.live="lessonType" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:border-gold-400 focus:outline-none">
                            <option value="video">Video</option>
                            <option value="text">Texto / Artículo</option>
                            <option value="quiz">Quiz</option>
                            <option value="download">Descargable</option>
                        </select>
                    </div>
                </div>


                <div wire:ignore>
                    <x-ui.rich-editor model="lessonDescription" label="Descripción de la Lección" />
                </div>

                @if($lessonType === 'video')
                
                <div x-data="videoUpload()" wire:key="lesson-video-{{ $lessonId ?? 'new' }}">
                    <label class="block text-sm text-gray-400 mb-2">Video Principal</label>
                    <div class="space-y-3">
                        @if($lessonVideoUrl)
                        <div class="p-3 bg-dark-bg rounded-lg border border-gold-400/30 flex items-center gap-3">
                            <ion-icon wire:ignore name="videocam" class="text-gold-400 text-xl"></ion-icon>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-white truncate">Video cargado</p>
                                <p class="text-xs text-gray-500 truncate">{{ $lessonVideoUrl }}</p>
                            </div>
                            <button type="button" wire:click="$set('lessonVideoUrl', '')" class="text-gray-400 hover:text-red-500"><ion-icon wire:ignore name="trash"></ion-icon></button>
                        </div>
                        @endif

                        <div x-show="uploading" class="hidden" :class="{'hidden': !uploading}">
                            <div class="flex justify-between mb-1">
                                <span class="text-sm text-gold-400">Subiendo video...</span>
                                <span class="text-sm text-gold-400" x-text="progress + '%'"></span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-2">
                                <div class="bg-gold-400 h-2 rounded-full transition-all" :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <input type="text" wire:model.blur="lessonVideoUrl" placeholder="https://vimeo.com/... o Bunny URL" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:border-gold-400 focus:outline-none">
                            <label class="bg-dark-hover px-4 rounded-lg text-white hover:bg-gold-400 hover:text-black transition-colors cursor-pointer flex items-center">
                                <ion-icon wire:ignore name="cloud-upload"></ion-icon>
                                <input type="file" @change="uploadVideo($event)" accept="video/*" class="hidden">
                            </label>
                        </div>
                    </div>
                </div>
                @endif

                @if($lessonType === 'download')
                
                <div class="bg-dark-bg p-4 rounded-lg border border-dark-border space-y-4" wire:key="lesson-download-{{ $lessonId ?? 'new' }}">
                    <h4 class="text-sm font-bold text-white flex items-center gap-2">
                        <ion-icon wire:ignore name="download" class="text-gold-400"></ion-icon>
                        Configuración de Descarga
                    </h4>
                    
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Tipo de Descarga</label>
                        <select wire:model.live="lessonDownloadType" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:border-gold-400 focus:outline-none">
                            <option value="url">URL Externa / Archivo</option>
                            <option value="library">Recurso de la Biblioteca</option>
                        </select>
                    </div>

                    @if($lessonDownloadType === 'url')
                    <div wire:key="download-url-field">
                        <label class="block text-sm text-gray-400 mb-1">URL de Descarga</label>
                        <input type="url" wire:model="lessonDownloadUrl" placeholder="https://ejemplo.com/archivo.pdf" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:border-gold-400 focus:outline-none">
                    </div>
                    @endif

                    @if($lessonDownloadType === 'library')
                    <div wire:key="download-library-field">
                        <label class="block text-sm text-gray-400 mb-1">Seleccionar Recurso</label>

                        @if($selectedResourceData)
                            <div class="flex items-center justify-between gap-3 p-3 bg-dark-input border border-gold-400/30 rounded-lg">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-white truncate">{{ $selectedResourceData['title'] }}</p>
                                    <p class="text-xs text-gray-500">{{ (float)$selectedResourceData['price'] > 0 ? '$'.number_format($selectedResourceData['price'], 2) : 'Gratis' }}</p>
                                </div>
                                <button type="button" wire:click="clearLibraryResource" class="text-gray-400 hover:text-red-500 shrink-0">
                                    <ion-icon wire:ignore name="close-circle"></ion-icon>
                                </button>
                            </div>
                        @else
                            <div class="relative">
                                <ion-icon wire:ignore name="search-outline" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-lg text-gray-500"></ion-icon>
                                <input type="text" wire:model.live.debounce.300ms="resourceSearchQuery" placeholder="Buscar recurso por nombre..." class="w-full bg-dark-input border border-dark-border rounded-lg pl-10 pr-4 py-2 text-white focus:border-gold-400 focus:outline-none" autocomplete="off" spellcheck="false">
                            </div>

                            @if(strlen($resourceSearchQuery) >= 1)
                            <div class="mt-2 rounded-lg border border-dark-border bg-dark-bg/80 p-1 space-y-1 max-h-56 overflow-y-auto">
                                @forelse($resourceSearchResults as $resource)
                                    <button type="button" wire:click="selectLibraryResource({{ $resource['id'] }})" class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left hover:bg-dark-hover transition-colors">
                                        <span class="text-sm text-white truncate">{{ $resource['title'] }}</span>
                                        <span class="text-xs text-gray-400 shrink-0">{{ (float)$resource['price'] > 0 ? '$'.number_format($resource['price'], 2) : 'Gratis' }}</span>
                                    </button>
                                @empty
                                    <div class="px-3 py-3 text-xs text-gray-500">No se encontraron recursos con ese criterio.</div>
                                @endforelse
                            </div>
                            @endif
                        @endif
                    </div>

                    @php $isPaid = $selectedResourceData && (float)$selectedResourceData['price'] > 0; @endphp

                    @if($isPaid)
                    <div class="mt-4" wire:key="download-mode-field">
                        <label class="block text-sm text-gray-400 mb-2">Modo de Acceso al Recurso de Pago</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="flex items-center gap-3 p-3 border border-dark-border rounded-lg cursor-pointer hover:bg-dark-hover transition-colors">
                                <input type="radio" wire:model="lessonDownloadMode" value="enrollment" class="accent-gold-400">
                                <div>
                                    <span class="block text-sm text-white font-bold">Al inscribirse al curso</span>
                                    <span class="block text-xs text-gray-500">Se incluye con el curso</span>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-dark-border rounded-lg cursor-pointer hover:bg-dark-hover transition-colors">
                                <input type="radio" wire:model="lessonDownloadMode" value="recommendation" class="accent-gold-400">
                                <div>
                                    <span class="block text-sm text-white font-bold">Solo recomendación</span>
                                    <span class="block text-xs text-gray-500">Debe comprarse por separado</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    @endif
                    @endif
                </div>
                @endif

                @if($lessonType === 'text')
                <div class="bg-dark-bg p-4 rounded-lg border border-dark-border space-y-4" wire:key="lesson-article-{{ $lessonId ?? 'new' }}">
                    <h4 class="text-sm font-bold text-white flex items-center gap-2">
                        <ion-icon wire:ignore name="document-text" class="text-gold-400"></ion-icon>
                        Contenido del Artículo
                    </h4>

                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Fuente del Contenido</label>
                        <select wire:model.live="lessonArticleType" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:border-gold-400 focus:outline-none">
                            <option value="custom">Escribir Contenido (Personalizado)</option>
                            <option value="blog">Seleccionar Artículo del Blog</option>
                        </select>
                    </div>

                    @if($lessonArticleType === 'custom')
                    <div wire:key="article-custom-field" wire:ignore>
                        <x-ui.rich-editor model="lessonContent" label="Contenido de Lectura" />
                    </div>
                    @endif

                    @if($lessonArticleType === 'blog')
                    <div wire:key="article-blog-field">
                        <label class="block text-sm text-gray-400 mb-1">Buscar y Seleccionar Post</label>

                        @if($selectedBlogData)
                            <div class="flex items-center justify-between gap-3 p-3 bg-dark-input border border-gold-400/30 rounded-lg">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-white truncate">{{ $selectedBlogData['title'] }}</p>
                                </div>
                                <button type="button" wire:click="clearBlogSelection" class="text-gray-400 hover:text-red-500 shrink-0">
                                    <ion-icon wire:ignore name="close-circle"></ion-icon>
                                </button>
                            </div>
                        @else
                            <div class="relative">
                                <ion-icon wire:ignore name="search-outline" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-lg text-gray-500"></ion-icon>
                                <input type="text" wire:model.live.debounce.300ms="blogSearchQuery" placeholder="Escribe el título del blog..." class="w-full bg-dark-input border border-dark-border rounded-lg pl-10 pr-4 py-2 text-white focus:border-gold-400 focus:outline-none" autocomplete="off" spellcheck="false">
                            </div>

                            @if(strlen($blogSearchQuery) >= 1)
                            <div class="mt-2 rounded-lg border border-dark-border bg-dark-bg/80 p-1 space-y-1 max-h-56 overflow-y-auto">
                                @forelse($blogSearchResults as $blog)
                                    <button type="button" wire:click="selectBlog({{ $blog['id'] }})" class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left hover:bg-dark-hover transition-colors">
                                        <span class="text-sm text-white truncate">{{ $blog['title'] }}</span>
                                    </button>
                                @empty
                                    <div class="px-3 py-3 text-xs text-gray-500">No se encontraron artículos con ese título.</div>
                                @endforelse
                            </div>
                            @endif
                        @endif
                    </div>
                    @endif
                </div>
                @endif

                <div class="bg-dark-bg p-4 rounded-lg border border-dark-border mb-4" x-data="{ newResourceName: '', newResourceUrl: '' }">
                    <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                        <ion-icon wire:ignore name="attach-outline" class="text-gold-400"></ion-icon>
                        Recursos Adicionales
                    </h4>
                    
                    <div class="space-y-3 mb-4">
                        @foreach($lessonResources as $index => $resource)
                        <div class="flex items-center gap-3 p-3 border border-dark-border rounded-lg bg-dark-card" wire:key="resource-{{ $index }}">
                            <div class="w-8 h-8 rounded-lg bg-dark-bg border border-dark-border flex items-center justify-center shrink-0">
                                <ion-icon wire:ignore name="document-outline" class="text-gray-400"></ion-icon>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-white font-bold truncate">{{ $resource['name'] }}</p>
                                <a href="{{ $resource['url'] }}" target="_blank" class="text-xs text-blue-400 hover:underline truncate block">{{ $resource['url'] }}</a>
                            </div>
                            <button type="button" wire:click="removeResource({{ $index }})" class="p-2 text-gray-500 hover:text-red-500 shrink-0">
                                <ion-icon wire:ignore name="trash-outline"></ion-icon>
                            </button>
                        </div>
                        @endforeach
                        
                        @if(count($lessonResources) === 0)
                        <p class="text-xs text-gray-500 italic">No hay recursos agregados a esta lección.</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-5">
                            <label class="block text-xs text-gray-400 mb-1">Nombre del recurso</label>
                            <input type="text" x-model="newResourceName" placeholder="Ej: Documento PDF" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none text-sm">
                        </div>
                        <div class="md:col-span-5">
                            <label class="block text-xs text-gray-400 mb-1">Enlace / URL del archivo</label>
                            <input type="url" x-model="newResourceUrl" placeholder="https://..." class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <button type="button" @click="$wire.addResource(newResourceName, newResourceUrl).then(() => { newResourceName = ''; newResourceUrl = ''; })" class="w-full bg-dark-hover hover:bg-gold-400 hover:text-black text-white px-3 py-2 rounded-lg text-sm font-bold transition-colors">
                                Agregar
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-dark-bg p-4 rounded-lg border border-dark-border">
                    <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                        <ion-icon wire:ignore name="lock-closed" class="text-gold-400"></ion-icon>
                        Reglas de Acceso
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <label class="flex items-center gap-3 p-3 border border-dark-border rounded-lg cursor-pointer hover:bg-dark-hover transition-colors">
                            <input type="radio" wire:model="lessonAccessLevel" value="free" class="accent-gold-400">
                            <div>
                                <span class="block text-sm text-white font-bold">Preview Gratis</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3 border border-dark-border rounded-lg cursor-pointer hover:bg-dark-hover transition-colors">
                            <input type="radio" wire:model="lessonAccessLevel" value="basic" class="accent-gold-400">
                            <div>
                                <span class="block text-sm text-white font-bold">Compradores</span>
                            </div>
                        </label>
                        @if(($course->pricing_type ?? 'one-time') === 'plans')
                            @foreach(($course->plans ?? []) as $index => $plan)
                            <label class="flex items-center gap-3 p-3 border border-dark-border rounded-lg cursor-pointer hover:bg-dark-hover transition-colors">
                                <input type="radio" wire:model="lessonAccessLevel" value="plan_{{ $index }}" class="accent-gold-400">
                                <div>
                                    <span class="block text-sm text-white font-bold">{{ $plan['name'] }}</span>
                                </div>
                            </label>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-dark-border">
                    <button type="button" wire:click="closeLessonModal" class="px-4 py-2 text-sm font-bold text-gray-400 hover:text-white">Cancelar</button>
                    <button type="submit" class="px-4 py-2 text-sm font-bold bg-gold-400 text-black rounded-lg hover:bg-gold-500">
                        <span wire:loading.remove wire:target="saveLesson">Guardar Lección</span>
                        <span wire:loading wire:target="saveLesson"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>

@script
<script>
    Alpine.data('sortableModules', () => ({
        init() {
            let container = document.getElementById('modules-container');
            if(container) {
                new Sortable(container, {
                    handle: '.module-drag-handle',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: (evt) => {
                        let ids = Array.from(container.children).map(el => el.getAttribute('data-id'));
                        $wire.reorderModules(ids);
                    }
                });
            }
        }
    }));

    Alpine.data('sortableLessons', (moduleId) => ({
        init() {
            let container = this.$el;
            new Sortable(container, {
                handle: '.lesson-drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: (evt) => {
                    let ids = Array.from(container.children).map(el => el.getAttribute('data-id'));
                    if(ids.length > 0 && ids[0] !== null) {
                        $wire.reorderLessons(moduleId, ids);
                    }
                }
            });
        }
    }));



    Alpine.data('videoUpload', () => ({
        uploading: false,
        progress: 0,
        async uploadVideo(e) {
            const file = e.target.files[0];
            if (!file) return;

            this.uploading = true;
            this.progress = 0;
            

            let duration = 0;
            const video = document.createElement('video');
            video.preload = 'metadata';
            video.onloadedmetadata = function() {
                window.URL.revokeObjectURL(video.src);
                duration = Math.round(video.duration);
            };
            video.src = URL.createObjectURL(file);


            const initData = await $wire.initVideoUpload(file.name);
            
            if (!initData) {
                this.uploading = false;
                return;
            }

            const { video_id, authorization_signature, expiration_time, library_id, collection_id } = initData;

            const upload = new tus.Upload(file, {
                endpoint: 'https://video.bunnycdn.com/tusupload',
                retryDelays: [0, 3000, 5000, 10000, 20000],
                headers: {
                    'AuthorizationSignature': authorization_signature,
                    'AuthorizationExpire': expiration_time,
                    'VideoId': video_id,
                    'LibraryId': '' + library_id,
                },
                metadata: { filetype: file.type, title: file.name, collection: collection_id || '' },
                onError: (error) => {
                    console.error("Upload failed: " + error);
                    this.uploading = false;
                    alert('Error al subir: ' + error);
                },
                onProgress: (bytesUploaded, bytesTotal) => {
                    this.progress = ((bytesUploaded / bytesTotal) * 100).toFixed(0);
                },
                onSuccess: () => {
                    this.uploading = false;
                    $wire.saveVideoUploadSuccess(video_id, library_id, duration);
                }
            });
            
            upload.start();
        }
    }));
</script>
@endscript
