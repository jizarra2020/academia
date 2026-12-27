<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Editor de Paquete - Panel de Socios Elitmaster Academy">
    <title>{{ $package->title }} - Editar Paquete - {{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}</title>
    @php
        $favicon = \App\Models\Setting::get('site_favicon');
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
        $faviconUrl = $favicon
            ? ($bunnyActive && $pullZone ? $pullZone . '/' . ltrim($favicon, '/') : asset('storage/' . $favicon))
            : asset('assets/images/favicon.png');
    @endphp
    <link href="{{ $faviconUrl }}" rel="icon" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/tus-js-client@latest/dist/tus.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        .tab-btn.active {
            background-color: #ffc8001a;
            color: #ffc800;
            border-left: 3px solid #ffc800;
        }
        .rich-editor-content {
            min-height: 200px;
            outline: none;
        }
        .rich-editor-content ul { list-style-type: disc; margin-left: 1.5rem; }
        .rich-editor-content ol { list-style-type: decimal; margin-left: 1.5rem; }
        .rich-editor-content h1 { font-size: 1.5rem; font-weight: bold; margin-bottom: 0.5rem; }
        .rich-editor-content h2 { font-size: 1.25rem; font-weight: bold; margin-bottom: 0.5rem; }
        .rich-editor-content a { color: #ffc800; text-decoration: underline; }
        .rich-editor-content img { max-width: 100%; border-radius: 0.5rem; margin: 1rem 0; }
        .rich-editor-content blockquote { border-left: 4px solid #ffc800; padding-left: 1rem; color: #9ca3af; font-style: italic; }
        .course-card.selected { border-color: #ffc800; background: rgba(255,200,0,0.05); }
        .course-card.selected .check-badge { display: flex; }
        .check-badge { display: none; }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased overflow-hidden h-screen flex selection:bg-gold-400 selection:text-black">
    @php
        $user = auth()->user();
        $statusBadge = $package->status_badge;
    @endphp

    <aside id="sidebar-mini" class="w-20 bg-dark-bg border-r border-dark-border flex flex-col items-center py-6 z-20 hidden md:flex">
        <a href="{{ route('partner.dashboard') }}" class="w-10 h-10 bg-gold-400 rounded-xl flex items-center justify-center text-black font-bold text-xl mb-8 hover:scale-110 transition-transform">EA</a>
        <nav class="flex-1 space-y-4 w-full flex flex-col items-center">
            <a href="{{ route('partner.packages.index') }}" class="w-10 h-10 rounded-lg flex items-center justify-center text-gold-400 bg-gold-400/10 transition-colors" title="Volver a mis paquetes">
                <ion-icon name="arrow-back" class="text-xl"></ion-icon>
            </a>
            <div class="w-8 h-px bg-dark-border my-2"></div>
            <button onclick="switchTab('general')" id="tab-general" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-white bg-dark-hover hover:bg-gold-400 hover:text-black transition-all active-tab-indicator relative">
                <ion-icon name="settings-outline" class="text-xl"></ion-icon>
            </button>
            <button onclick="switchTab('courses')" id="tab-courses" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-gray-500 hover:bg-dark-hover hover:text-white transition-all">
                <ion-icon name="grid-outline" class="text-xl"></ion-icon>
            </button>
            <button onclick="switchTab('pricing')" id="tab-pricing" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-gray-500 hover:bg-dark-hover hover:text-white transition-all">
                <ion-icon name="pricetag-outline" class="text-xl"></ion-icon>
            </button>
        </nav>
        <button class="w-10 h-10 rounded-full overflow-hidden border border-gray-600 mt-auto">
             <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
        </button>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-dark-bg">
        <header class="h-16 bg-dark-bg border-b border-dark-border flex items-center justify-between px-6 z-10">
            <div class="flex items-center gap-4">
                <a href="{{ route('partner.packages.index') }}" class="md:hidden text-gray-400"><ion-icon name="arrow-back"></ion-icon></a>
                <div>
                    <h1 class="text-lg font-bold text-white flex items-center gap-2">
                        {{ $package->title }}
                        <span class="px-2 py-0.5 rounded text-[10px] {{ $statusBadge['bg'] }}/20 {{ str_replace('text-', 'text-', $statusBadge['text_color']) }} font-bold border {{ $statusBadge['bg'] }}/30 uppercase">{{ $statusBadge['text'] }}</span>
                    </h1>
                    <p class="text-xs text-gray-500">Último guardado: {{ $package->updated_at->diffForHumans() }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($package->status === 'published')
                    <a href="{{ route('packages.show', $package->slug) }}" target="_blank" class="px-4 py-2 text-xs font-bold text-gray-400 hover:text-white bg-dark-card border border-dark-border rounded-lg transition-colors hidden sm:block">Previsualizar</a>
                @endif

                <button onclick="saveChanges()" id="btn-save" class="px-5 py-2 text-xs font-bold text-black bg-gold-400 hover:bg-gold-500 rounded-lg shadow-lg shadow-gold-400/20 transition-all flex items-center gap-2">
                    <ion-icon name="save"></ion-icon> Guardar Cambios
                </button>

                <div class="relative" id="status-dropdown">
                    <button onclick="toggleStatusDropdown()" type="button" class="px-4 py-2 text-xs font-bold bg-dark-card border border-dark-border text-gray-400 hover:text-white rounded-lg transition-colors flex items-center gap-2">
                        <ion-icon name="rocket"></ion-icon>
                        <span class="hidden sm:inline">Estado</span>
                        <ion-icon name="chevron-down" class="text-xs"></ion-icon>
                    </button>
                    <div id="status-dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden z-50">
                        @if($package->status === 'published')
                            <div class="p-3 border-b border-dark-border">
                                <span class="text-green-400 text-xs font-bold flex items-center gap-2">
                                    <ion-icon name="checkmark-circle"></ion-icon> Paquete Publicado
                                </span>
                            </div>
                            <button type="button" onclick="changeStatus('draft')" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                                <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                                Convertir a Borrador
                            </button>
                        @elseif($package->status === 'pending')
                            <div class="p-3 border-b border-dark-border">
                                <span class="text-yellow-400 text-xs font-bold flex items-center gap-2">
                                    <ion-icon name="time"></ion-icon> En Revisión
                                </span>
                            </div>
                            <button type="button" onclick="changeStatus('draft')" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                                <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                                Cancelar y Guardar como Borrador
                            </button>
                        @else
                            @if($user->auto_publish)
                                <button type="button" onclick="publishNow()" class="w-full text-left px-4 py-3 text-sm text-green-400 hover:bg-green-500/10 transition-colors flex items-center gap-3 border-b border-dark-border">
                                    <ion-icon name="rocket" class="text-lg"></ion-icon>
                                    <div>
                                        <span class="font-bold">Publicar Ahora</span>
                                        <p class="text-xs text-gray-500">Tu paquete estará visible</p>
                                    </div>
                                </button>
                            @else
                                <button type="button" onclick="submitForReview()" class="w-full text-left px-4 py-3 text-sm text-gold-400 hover:bg-gold-400/10 transition-colors flex items-center gap-3 border-b border-dark-border">
                                    <ion-icon name="send" class="text-lg"></ion-icon>
                                    <div>
                                        <span class="font-bold">Enviar a Revisión</span>
                                        <p class="text-xs text-gray-500">Un admin revisará tu paquete</p>
                                    </div>
                                </button>
                            @endif
                            <button type="button" onclick="saveAsDraft()" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                                <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                                Guardar como Borrador
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto overflow-x-hidden p-6 relative">
            <form id="package-form" action="{{ route('partner.packages.update', $package->slug) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')


                <div id="view-general" class="max-w-4xl mx-auto space-y-8 animate-fade-in">
                    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
                        <h2 class="text-xl font-bold text-white mb-6">Información Básica</h2>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Nombre del Paquete <span class="text-red-400">*</span></label>
                                <input type="text" name="title" value="{{ $package->title }}" required class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-semibold text-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Subtítulo / Promesa</label>
                                <input type="text" name="subtitle" value="{{ $package->subtitle }}" placeholder="Ej: Aprende a dominar LLMs, Stable Diffusion y más desde cero." class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Categoría del Paquete</label>
                                <select name="category_id" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors cursor-pointer appearance-none">
                                    <option value="" disabled>Selecciona una categoría</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $package->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @if($category->children->count() > 0)
                                            @foreach($category->children as $child)
                                                <option value="{{ $child->id }}" {{ $package->category_id == $child->id ? 'selected' : '' }}>↳ {{ $child->name }}</option>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Descripción Detallada</label>
                                <div class="bg-dark-input border border-dark-border rounded-lg overflow-hidden flex flex-col">
                                    <div class="bg-dark-hover/30 p-2 border-b border-dark-border flex flex-wrap gap-1 text-gray-400 text-sm">
                                        <button type="button" onclick="formatDoc('bold')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Negrita"><span class="font-bold text-lg">B</span></button>
                                        <button type="button" onclick="formatDoc('italic')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Itálica"><ion-icon name="text"></ion-icon></button>
                                        <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                                        <button type="button" onclick="formatDoc('formatBlock', 'h2')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded font-bold" title="Título">H2</button>
                                        <button type="button" onclick="formatDoc('insertUnorderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Lista"><ion-icon name="list"></ion-icon></button>
                                        <button type="button" onclick="formatDoc('insertOrderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Lista Numerada"><ion-icon name="list-circle"></ion-icon></button>
                                        <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                                        <button type="button" onclick="addLink()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Insertar Link"><ion-icon name="link"></ion-icon></button>
                                        <button type="button" onclick="formatDoc('undo')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><ion-icon name="arrow-undo"></ion-icon></button>
                                    </div>
                                    <div id="editor-content" class="rich-editor-content w-full bg-transparent p-4 text-white focus:outline-none overflow-y-auto" contenteditable="true">{!! $package->description !!}</div>
                                    <input type="hidden" name="description" id="description-input">
                                </div>
                            </div>


                            <div class="border-t border-dark-border pt-6">
                                <label class="block text-sm font-medium text-gray-400 mb-3">Lo que aprenderán tus alumnos</label>
                                <div id="learning-list" class="space-y-3">
                                    @forelse($package->learning_points ?? [] as $index => $point)
                                    <div class="flex gap-2 group">
                                        <div class="flex items-center justify-center w-8 text-gold-400">
                                            <ion-icon name="checkmark-circle"></ion-icon>
                                        </div>
                                        <input type="text" name="learning_points[]" value="{{ $point }}" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                        <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                                    </div>
                                    @empty
                                    <div class="flex gap-2 group">
                                        <div class="flex items-center justify-center w-8 text-gold-400">
                                            <ion-icon name="checkmark-circle"></ion-icon>
                                        </div>
                                        <input type="text" name="learning_points[]" placeholder="Ej: Dominar los fundamentos de Python para IA" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                        <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                                    </div>
                                    @endforelse
                                </div>
                                <button type="button" onclick="addLearningItem()" class="mt-3 text-sm font-bold text-gold-400 hover:text-white flex items-center gap-2 px-2 py-1 rounded hover:bg-gold-400/10 transition-colors">
                                    <ion-icon name="add-circle"></ion-icon> Agregar punto de aprendizaje
                                </button>
                            </div>


                            <div class="border-t border-dark-border pt-6">
                                <label class="block text-sm font-medium text-gray-400 mb-3">Preguntas Frecuentes (FAQ)</label>
                                <div id="faq-list" class="space-y-4">
                                    @forelse($package->faqs ?? [] as $index => $faq)
                                    <div class="bg-dark-panel p-4 rounded-lg border border-dark-border relative group">
                                        <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-gray-500 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                                        <div class="mb-3">
                                            <label class="text-xs text-gold-400 font-bold uppercase mb-1 block">Pregunta</label>
                                            <input type="text" name="faqs[{{ $index }}][question]" value="{{ $faq['question'] ?? '' }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors font-semibold">
                                        </div>
                                        <div>
                                            <label class="text-xs text-gray-500 font-bold uppercase mb-1 block">Respuesta</label>
                                            <textarea name="faqs[{{ $index }}][answer]" rows="2" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors resize-none text-sm">{{ $faq['answer'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    @empty
                                    @endforelse
                                </div>
                                <button type="button" onclick="addFaqItem()" class="mt-3 text-sm font-bold text-gold-400 hover:text-white flex items-center gap-2 px-2 py-1 rounded hover:bg-gold-400/10 transition-colors">
                                    <ion-icon name="add-circle"></ion-icon> Agregar Pregunta Frecuente
                                </button>
                            </div>


                            <div class="border-t border-dark-border pt-6">
                                <h3 class="text-lg font-bold text-white mb-4">Detalles del Paquete</h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-2">Duración</label>
                                        <input type="text" name="duration" value="{{ $package->duration }}" placeholder="Ej: 10 horas de contenido" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-2">Nivel</label>
                                        <select name="level" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors cursor-pointer appearance-none">
                                            <option value="beginner" {{ ($package->level ?? 'beginner') == 'beginner' ? 'selected' : '' }}>Principiante</option>
                                            <option value="intermediate" {{ ($package->level ?? '') == 'intermediate' ? 'selected' : '' }}>Intermedio</option>
                                            <option value="advanced" {{ ($package->level ?? '') == 'advanced' ? 'selected' : '' }}>Avanzado</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-2">Idioma</label>
                                        <input type="text" name="language" value="{{ $package->language ?? 'Español' }}" placeholder="Ej: Español" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    </div>
                                </div>
                            </div>


                            <div class="border-t border-dark-border pt-6">
                                <label class="block text-sm font-medium text-gray-400 mb-3">Requisitos Previos</label>
                                <p class="text-xs text-gray-500 mb-3">¿Qué necesitan saber o tener los estudiantes antes de tomar el paquete?</p>
                                <div id="requirements-list" class="space-y-3">
                                    @forelse($package->requirements ?? [] as $index => $requirement)
                                    <div class="flex gap-2 group">
                                        <div class="flex items-center justify-center w-8 text-purple-400">
                                            <ion-icon name="alert-circle"></ion-icon>
                                        </div>
                                        <input type="text" name="requirements[]" value="{{ $requirement }}" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                        <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                                    </div>
                                    @empty
                                    <div class="flex gap-2 group">
                                        <div class="flex items-center justify-center w-8 text-purple-400">
                                            <ion-icon name="alert-circle"></ion-icon>
                                        </div>
                                        <input type="text" name="requirements[]" placeholder="Ej: Conocimientos básicos de computación" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                        <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                                    </div>
                                    @endforelse
                                </div>
                                <button type="button" onclick="addRequirementItem()" class="mt-3 text-sm font-bold text-purple-400 hover:text-white flex items-center gap-2 px-2 py-1 rounded hover:bg-purple-400/10 transition-colors">
                                    <ion-icon name="add-circle"></ion-icon> Agregar requisito
                                </button>
                            </div>


                            <div class="border-t border-dark-border pt-6">
                                <label class="block text-sm font-medium text-gray-400 mb-3">¿Qué incluye el paquete?</label>
                                <p class="text-xs text-gray-500 mb-3">Menciona los beneficios adicionales que obtienen los estudiantes</p>
                                <div id="includes-list" class="space-y-3">
                                    @forelse($package->includes ?? [] as $index => $include)
                                    <div class="flex gap-2 group">
                                        <div class="flex items-center justify-center w-8 text-green-400">
                                            <ion-icon name="gift"></ion-icon>
                                        </div>
                                        <input type="text" name="includes[]" value="{{ $include }}" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                        <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                                    </div>
                                    @empty
                                    <div class="flex gap-2 group">
                                        <div class="flex items-center justify-center w-8 text-green-400">
                                            <ion-icon name="gift"></ion-icon>
                                        </div>
                                        <input type="text" name="includes[]" placeholder="Ej: Acceso de por vida al contenido" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                        <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                                    </div>
                                    @endforelse
                                </div>
                                <button type="button" onclick="addIncludeItem()" class="mt-3 text-sm font-bold text-green-400 hover:text-white flex items-center gap-2 px-2 py-1 rounded hover:bg-green-400/10 transition-colors">
                                    <ion-icon name="add-circle"></ion-icon> Agregar elemento
                                </button>
                            </div>


                            <div class="border-t border-dark-border pt-6">
                                <h3 class="text-lg font-bold text-white mb-4">Opciones Adicionales</h3>
                                <div class="space-y-4">

                                    <div class="p-4 bg-dark-panel rounded-lg border border-dark-border">
                                        <label class="font-semibold text-white block mb-2">Comunidad Privada (Opcional)</label>
                                        <p class="text-xs text-gray-500 mb-3">Añade un enlace a tu grupo de Discord, Telegram, WhatsApp u otra comunidad para tus estudiantes</p>
                                        <input type="text" name="community_link" value="{{ $package->community_link }}" placeholder="Ej: https://discord.gg/tu-servidor" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8 flex flex-col md:flex-row gap-8 mt-8">

                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-white mb-2">Portada del Paquete</h2>
                            <p class="text-xs text-gray-500 mb-6">Sube una imagen de 1280x720 px (16:9)</p>
                            <label id="thumbnail-label" class="border-2 border-dashed border-dark-border rounded-xl aspect-video bg-dark-bg flex flex-col items-center justify-center text-gray-500 hover:border-gold-400 hover:text-gold-400 cursor-pointer transition-colors relative overflow-hidden group">
                                <img id="thumbnail-preview" src="{{ $package->image_url ?: '' }}" class="absolute inset-0 w-full h-full object-cover {{ $package->image_url ? 'opacity-50' : 'hidden' }} group-hover:opacity-20 transition-all">
                                <div id="thumbnail-upload-content" class="z-10 flex flex-col items-center">
                                    <ion-icon name="cloud-upload" class="text-3xl mb-2"></ion-icon>
                                    <span class="text-sm font-bold">{{ $package->image_url ? 'Cambiar Portada' : 'Subir Portada' }}</span>
                                </div>
                                <div id="thumbnail-progress" class="z-10 hidden flex flex-col items-center">
                                    <ion-icon name="sync" class="text-3xl mb-2 animate-spin text-gold-400"></ion-icon>
                                    <span class="text-sm font-bold text-gold-400">Subiendo...</span>
                                </div>
                                <input type="file" id="thumbnail-input" accept="image/*" class="hidden" onchange="uploadImage(this)">
                            </label>
                        </div>

                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-white mb-2">Video de Promoción</h2>
                            <p class="text-xs text-gray-500 mb-4">Elige un video para mostrar en la landing page del paquete.</p>
                            <div class="flex gap-2 mb-4 border-b border-dark-border">
                                <button type="button" onclick="toggleVideoSource('upload')" id="btn-vid-upload" class="pb-2 text-sm font-bold text-gold-400 border-b-2 border-gold-400 transition-colors">Subir Archivo</button>
                                <button type="button" onclick="toggleVideoSource('url')" id="btn-vid-url" class="pb-2 text-sm font-bold text-gray-500 hover:text-white transition-colors">URL Externa</button>
                            </div>
                            <div id="video-source-upload" class="space-y-4">
                                @if($package->promo_video_url && $package->promo_video_path)
                                <div id="video-uploaded-info" class="flex items-center gap-3 p-3 rounded-lg border border-gold-400/30 bg-gold-400/5">
                                    <ion-icon name="videocam" class="text-gold-400 text-xl"></ion-icon>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-white truncate">Video Promocional</p>
                                        <p class="text-xs text-gray-500">Video subido a Bunny Stream</p>
                                    </div>
                                    <button type="button" onclick="deletePromoVideo()" class="text-gray-400 hover:text-red-500"><ion-icon name="trash"></ion-icon></button>
                                </div>
                                @endif
                                <div id="video-progress-container" class="hidden">
                                    <div class="flex justify-between mb-1">
                                        <span class="text-sm font-medium text-gold-400">Subiendo video...</span>
                                        <span class="text-sm font-medium text-gold-400" id="video-progress-text">0%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-2.5">
                                        <div class="bg-gold-400 h-2.5 rounded-full transition-all duration-300" id="video-progress-bar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="bg-dark-input border-2 border-dashed border-dark-border rounded-xl p-6 text-center hover:border-gold-400 transition-colors relative">
                                    <ion-icon name="film" class="text-3xl text-gray-500 mb-2"></ion-icon>
                                    <p class="text-sm font-bold text-white mb-1">Subir archivo MP4 o WebM</p>
                                    <p class="text-xs text-gray-500">Máximo 500MB. Te recomendamos usar videos cortos de menos de 3 minutos.</p>
                                    <input type="file" id="video-input" accept="video/mp4,video/webm" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                </div>
                            </div>
                            <div id="video-source-url" class="hidden space-y-4">
                                <p class="text-xs text-gray-500">Ingresa la URL de un video de YouTube, Vimeo, o Bunny Stream (m3u8/mp4).</p>
                                <input type="text" name="promo_video_url" value="{{ $package->promo_video_url }}" placeholder="Ej: https://youtube.com/watch?v=..." class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                <input type="hidden" name="promo_video_path" value="{{ $package->promo_video_path }}">
                            </div>
                        </div>
                    </div>
                </div>


                <div id="view-courses" class="max-w-4xl mx-auto space-y-8 animate-fade-in hidden">
                    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-white flex items-center gap-2"><ion-icon name="play-circle" class="text-gold-400"></ion-icon> Cursos Incluidos</h2>
                                <p class="text-xs text-gray-500 mt-1">Selecciona los cursos de tu catálogo que formarán parte de este paquete.</p>
                            </div>
                        </div>

                        @if($availableCourses->isEmpty())
                            <div class="p-8 bg-dark-bg rounded-lg border border-dashed border-dark-border text-center">
                                <div class="w-16 h-16 rounded-full bg-dark-hover flex items-center justify-center mx-auto mb-4">
                                    <ion-icon name="library-outline" class="text-3xl text-gray-500"></ion-icon>
                                </div>
                                <h3 class="text-white font-bold mb-2">Aún no tienes cursos</h3>
                                <p class="text-sm text-gray-500 mb-4">Debes crear al menos un curso antes de armar un paquete.</p>
                                <a href="{{ route('partner.courses.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-black bg-gold-400 hover:bg-gold-500 px-4 py-2 rounded-lg transition-colors">
                                    Ir a Mis Cursos
                                </a>
                            </div>
                        @else

                            <div class="relative mb-6">
                                <ion-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                                <input type="text" id="course-search" placeholder="Buscar curso por nombre..." oninput="filterCourses(this.value)"
                                    class="w-full bg-dark-input border border-dark-border rounded-lg pl-11 pr-4 py-3 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
                            </div>

                            <div class="space-y-3 max-h-[500px] overflow-y-auto pr-2" id="courses-list">
                                @foreach($availableCourses as $course)
                                    @php
                                        $isSelected = $package->courses->contains('id', $course->id);
                                        $displayPrice = $course->display_price;
                                    @endphp
                                    <label class="course-card flex items-center gap-4 p-4 rounded-xl border border-dark-border bg-dark-bg cursor-pointer hover:border-gold-400/50 transition-all {{ $isSelected ? 'selected' : '' }}"
                                        data-title="{{ strtolower($course->title) }}">
                                        <input type="checkbox" name="course_ids[]" value="{{ $course->id }}"
                                            class="sr-only course-checkbox" {{ $isSelected ? 'checked' : '' }}
                                            onchange="updateSelectedCourses()">

                                        <div class="check-badge w-6 h-6 rounded-full bg-gold-400 flex items-center justify-center flex-shrink-0 shadow-lg shadow-gold-400/20">
                                            <ion-icon name="checkmark" class="text-black text-sm font-bold"></ion-icon>
                                        </div>
                                        <div class="w-6 h-6 rounded-full border-2 border-gray-600 flex-shrink-0 {{ $isSelected ? 'hidden' : '' }}" id="empty-check-{{ $course->id }}"></div>

                                        @if($course->thumbnail_url)
                                            <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-16 h-12 rounded-lg object-cover flex-shrink-0">
                                        @else
                                            <div class="w-16 h-12 rounded-lg bg-dark-hover flex items-center justify-center flex-shrink-0">
                                                <ion-icon name="play" class="text-gray-600 text-xl"></ion-icon>
                                            </div>
                                        @endif

                                        <div class="flex-1 min-w-0">
                                            <p class="text-base font-bold text-white truncate">{{ $course->title }}</p>
                                            <div class="flex items-center gap-3 mt-1">
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <ion-icon name="pricetag-outline"></ion-icon>
                                                    @if($displayPrice > 0) ${{ number_format($displayPrice, 2) }} @else Gratis @endif
                                                </span>
                                                <span class="w-1 h-1 rounded-full bg-gray-600"></span>
                                                <span class="text-xs text-gray-500 capitalize flex items-center gap-1">
                                                    <ion-icon name="disc-outline"></ion-icon> {{ $course->status }}
                                                </span>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-6 pt-4 border-t border-dark-border flex items-center justify-between">
                                <div class="text-sm text-gray-400">
                                    <span id="selected-count" class="font-bold text-white bg-dark-hover px-2 py-0.5 rounded">{{ $package->courses->count() }}</span> cursos seleccionados
                                </div>
                            </div>
                        @endif
                    </div>
                </div>


                <div id="view-pricing" class="max-w-4xl mx-auto space-y-8 animate-fade-in hidden">
                    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
                        <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2"><ion-icon name="pricetag" class="text-gold-400"></ion-icon> Precio del Paquete</h2>
                        <p class="text-xs text-gray-500 mb-8">Define cuánto costará comprar este grupo de cursos. Generalmente, un paquete es más barato que comprar cada curso individualmente.</p>

                        <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
                            <h2 class="text-xl font-bold text-white mb-6">Configuración de Venta</h2>


                            <div class="flex flex-col sm:flex-row gap-4 mb-8">
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="pricing_type" value="one-time" class="peer hidden" {{ ($package->pricing_type ?? 'one-time') === 'one-time' ? 'checked' : '' }} onclick="togglePricingMode('one-time')">
                                    <div class="h-full p-4 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all text-center flex flex-col items-center justify-center gap-2">
                                        <ion-icon name="wallet" class="text-2xl mb-1"></ion-icon>
                                        <div>
                                            <span class="block font-bold text-white">Precio Único</span>
                                            <span class="text-xs text-gray-500">Venta tradicional</span>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="pricing_type" value="subscription" class="peer hidden" {{ ($package->pricing_type ?? '') === 'subscription' ? 'checked' : '' }} onclick="togglePricingMode('subscription')">
                                    <div class="h-full p-4 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all text-center flex flex-col items-center justify-center gap-2">
                                        <ion-icon name="repeat" class="text-2xl mb-1"></ion-icon>
                                        <div>
                                            <span class="block font-bold text-white">Suscripción</span>
                                            <span class="text-xs text-gray-500">Pago recurrente</span>
                                        </div>
                                    </div>
                                </label>
                            </div>


                            <div id="pricing-simple" class="grid grid-cols-1 md:grid-cols-2 gap-8 animate-fade-in {{ ($package->pricing_type ?? 'one-time') !== 'one-time' ? 'hidden' : '' }}">
                                <div class="space-y-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-2">Precio Regular ($)</label>
                                        <input type="number" name="price" id="pkg-price" value="{{ $package->price }}" step="0.01" min="0" required
                                            oninput="updateDiscount()"
                                            class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold text-2xl">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-2">Precio con Descuento ($) <span class="text-gray-600 font-normal">opcional</span></label>
                                        <input type="number" name="sale_price" id="pkg-sale-price" value="{{ $package->sale_price ?? '' }}" step="0.01" min="0"
                                            oninput="updateDiscount()"
                                            class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold text-2xl text-green-400">
                                        <p class="text-xs text-gray-500 mt-2">Si configuras un precio de descuento, este será el precio final cobrado al usuario.</p>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-center">
                                    <div class="p-6 bg-dark-bg border border-dark-border rounded-xl flex flex-col items-center justify-center text-center">
                                        <div id="discount-badge" class="mb-4 hidden p-2 px-4 bg-green-500/10 border border-green-500/20 rounded-full text-sm text-green-400 font-bold"></div>
                                        <div class="text-gray-400 text-sm mb-1">Valor individual total de los cursos:</div>
                                        <div id="total-original-value" class="text-2xl font-bold text-white line-through opacity-70"></div>

                                        <div class="mt-6 pt-6 border-t border-dark-border w-full">
                                            <div class="text-gold-400/80 text-xs mb-2"><ion-icon name="bulb"></ion-icon> Recomendación</div>
                                            <p class="text-xs text-gray-500">Ofrecer un descuento sobre el precio individual total ayuda a impulsar las ventas y aumentar el valor promedio del pedido.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div id="pricing-subscription" class="hidden animate-fade-in space-y-4 {{ ($package->pricing_type ?? '') === 'subscription' ? '!block' : '' }}">
                                <div class="bg-dark-bg p-4 rounded-lg border border-dark-border">
                                    <p class="text-sm text-gray-400 mb-4">Configura el precio de la suscripción recurrente para acceder al paquete.</p>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-400 mb-2">Precio Mensual ($)</label>
                                            <input type="number" name="subscription_monthly" value="{{ $package->subscription_monthly ?? '' }}" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-400 mb-2">Precio Trimestral ($)</label>
                                            <input type="number" name="subscription_quarterly" value="{{ $package->subscription_quarterly ?? '' }}" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-400 mb-2">Precio Anual ($)</label>
                                            <input type="number" name="subscription_yearly" value="{{ $package->subscription_yearly ?? '' }}" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </main>
    </div>


    <div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl transform translate-y-20 opacity-0 transition-all duration-300 flex items-center gap-3 z-50">
        <ion-icon name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
        <span class="font-bold text-sm" id="toast-msg">Cambios guardados correctamente</span>
    </div>

    <script>
        const UPLOAD_URL = '{{ route('partner.packages.upload-image', $package->slug) }}';
        const UPDATE_URL = '{{ route('partner.packages.update', $package->slug) }}';
        const STATUS_URL = '{{ route('partner.packages.change-status', $package->slug) }}';
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;

        // Tabs Logic
        function switchTab(tabId) {
            document.querySelectorAll('[id^="view-"]').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.editor-tab').forEach(el => {
                el.classList.remove('text-white', 'bg-dark-hover', 'active');
                el.classList.add('text-gray-500');
            });
            document.getElementById('view-' + tabId).classList.remove('hidden');
            const btn = document.getElementById('tab-' + tabId);
            btn.classList.remove('text-gray-500');
            btn.classList.add('text-white', 'bg-dark-hover', 'active');
        }

        // Rich Text Editor Commands
        function formatDoc(cmd, value=null) {
            document.execCommand(cmd, false, value);
            document.getElementById('editor-content').focus();
        }
        function addLink() {
            const url = prompt('Ingresa la URL:');
            if(url) formatDoc('createLink', url);
        }

        // Toast
        function showToast(msg = 'Guardado correctamente', isError = false) {
            const t = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            t.style.borderColor = isError ? '#ef4444' : '#ffc800';
            t.querySelector('ion-icon').name = isError ? 'alert-circle' : 'checkmark-circle';
            t.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => t.classList.add('translate-y-20', 'opacity-0'), 3000);
        }

        let faqIndex = {{ count($package->faqs ?? []) }};

        function addLearningItem() {
            const list = document.getElementById('learning-list');
            const html = `
            <div class="flex gap-2 group animate-fade-in">
                <div class="flex items-center justify-center w-8 text-gold-400">
                    <ion-icon name="checkmark-circle"></ion-icon>
                </div>
                <input type="text" name="learning_points[]" placeholder="Nuevo punto de aprendizaje..." class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
            </div>`;
            list.insertAdjacentHTML('beforeend', html);
        }
        function addFaqItem() {
            const list = document.getElementById('faq-list');
            const html = `
            <div class="bg-dark-panel p-4 rounded-lg border border-dark-border relative group animate-fade-in">
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-gray-500 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
                <div class="mb-3">
                    <label class="text-xs text-gold-400 font-bold uppercase mb-1 block">Pregunta</label>
                    <input type="text" name="faqs[${faqIndex}][question]" placeholder="¿Cuál es la pregunta?" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors font-semibold">
                </div>
                <div>
                    <label class="text-xs text-gray-500 font-bold uppercase mb-1 block">Respuesta</label>
                    <textarea name="faqs[${faqIndex}][answer]" rows="2" placeholder="Escribe la respuesta aquí..." class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors resize-none text-sm"></textarea>
                </div>
            </div>`;
            list.insertAdjacentHTML('beforeend', html);
            faqIndex++;
        }
        function addRequirementItem() {
            const list = document.getElementById('requirements-list');
            const html = `
            <div class="flex gap-2 group animate-fade-in">
                <div class="flex items-center justify-center w-8 text-purple-400">
                    <ion-icon name="alert-circle"></ion-icon>
                </div>
                <input type="text" name="requirements[]" placeholder="Nuevo requisito previo..." class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
            </div>`;
            list.insertAdjacentHTML('beforeend', html);
        }
        function addIncludeItem() {
            const list = document.getElementById('includes-list');
            const html = `
            <div class="flex gap-2 group animate-fade-in">
                <div class="flex items-center justify-center w-8 text-green-400">
                    <ion-icon name="gift"></ion-icon>
                </div>
                <input type="text" name="includes[]" placeholder="Nuevo elemento incluido..." class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
                <button type="button" onclick="this.closest('.flex').remove()" class="p-2 text-gray-500 hover:text-red-500 opacity-50 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>
            </div>`;
            list.insertAdjacentHTML('beforeend', html);
        }

        function toggleStatusDropdown() {
            document.getElementById('status-dropdown-menu').classList.toggle('hidden');
        }

        // Save Form
        function saveChanges() {
            const content = document.getElementById('editor-content').innerHTML;
            document.getElementById('description-input').value = content;

            const form = document.getElementById('package-form');
            const data = new FormData(form);
            data.append('_method', 'PUT');

            const btn = document.getElementById('btn-save');
            const originalContent = btn.innerHTML;
            btn.innerHTML = '<ion-icon name="sync" class="animate-spin"></ion-icon> Guardando...';
            btn.disabled = true;

            fetch(UPDATE_URL, {
                method: 'POST', body: data,
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
            })
            .then(async response => {
                const json = await response.json();
                btn.innerHTML = originalContent;
                btn.disabled = false;

                if (json.success) { showToast('Paquete guardado correctamente'); }
                else { showToast(json.message || 'Error al guardar', true); }
            })
            .catch(e => {
                btn.innerHTML = originalContent;
                btn.disabled = false;
                showToast('Error de conexión', true);
            });
        }

        function submitForReview() {
            saveWithAction('submit_for_review');
            document.getElementById('status-dropdown-menu').classList.add('hidden');
        }

        function publishNow() {
            saveWithAction('publish_now');
            document.getElementById('status-dropdown-menu').classList.add('hidden');
        }

        function saveAsDraft() {
            saveWithAction('save_draft');
            document.getElementById('status-dropdown-menu').classList.add('hidden');
        }

        function saveWithAction(action) {
            const content = document.getElementById('editor-content').innerHTML;
            document.getElementById('description-input').value = content;

            const form = document.getElementById('package-form');
            const data = new FormData(form);
            data.append('_method', 'PUT');
            data.append(action, '1');

            fetch(UPDATE_URL, {
                method: 'POST', body: data,
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
            }).then(r => r.json()).then(json => {
                if(json.success) {
                    showToast('Cambios guardados');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast('Error al guardar', true);
                }
            });
        }

        async function changeStatus(status) {
            if (!confirm('¿Cambiar el estado del paquete?')) return;
            try {
                const res = await fetch(STATUS_URL, {
                    method: 'POST', body: JSON.stringify({ status }),
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (json.success) { showToast('Estado actualizado'); setTimeout(() => location.reload(), 800); }
            } catch (e) { showToast('Error al cambiar estado', true); }
            document.getElementById('status-dropdown-menu').classList.add('hidden');
        }

        // Image Upload
        async function uploadImage(input) {
            if (!input.files[0]) { return; }

            const content = document.getElementById('thumbnail-upload-content');
            const progress = document.getElementById('thumbnail-progress');
            const preview = document.getElementById('thumbnail-preview');

            content.classList.add('hidden');
            progress.classList.remove('hidden');
            preview.classList.add('opacity-20');

            const data = new FormData();
            data.append('image', input.files[0]);

            try {
                const res = await fetch(UPLOAD_URL, {
                    method: 'POST', body: data,
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (json.success) {
                    preview.src = json.image_url;
                    preview.classList.remove('hidden', 'opacity-20');
                    preview.classList.add('opacity-50');
                    content.querySelector('span').textContent = 'Cambiar Portada';
                    showToast('Imagen actualizada');
                } else { showToast('Error al subir imagen', true); }
            } catch (e) {
                showToast('Error de conexión', true);
                preview.classList.remove('opacity-20');
            } finally {
                content.classList.remove('hidden');
                progress.classList.add('hidden');
            }
        }

        const videoInput = document.getElementById('video-input');
        const videoProgressContainer = document.getElementById('video-progress-container');
        const videoProgressBar = document.getElementById('video-progress-bar');
        const videoProgressText = document.getElementById('video-progress-text');
        if(videoInput) {
            videoInput.addEventListener('change', async function(e) {
                const file = e.target.files[0];
                if (!file) return;
                videoProgressContainer.classList.remove('hidden');
                try {
                    const createResponse = await fetch('{{ route("partner.packages.create-promo-video", $package->slug) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ title: '{{ $package->title }} - Promo' })
                    });
                    if (!createResponse.ok) throw new Error('Failed to init upload');
                    const data = await createResponse.json();
                    const { video_id, authorization_signature, expiration_time, library_id } = data;
                    const upload = new tus.Upload(file, {
                        endpoint: 'https://video.bunnycdn.com/tusupload',
                        retryDelays: [0, 3000, 5000, 10000, 20000],
                        headers: {
                            'AuthorizationSignature': authorization_signature,
                            'AuthorizationExpire': expiration_time,
                            'VideoId': video_id,
                            'LibraryId': '' + library_id,
                        },
                        metadata: {
                            filetype: file.type,
                            title: '{{ $package->title }} - Promo',
                            collection: ''
                        },
                        onError: function(error) {
                            console.error("Upload failed: " + error);
                            videoProgressContainer.classList.add('hidden');
                            alert('Error al subir el video: ' + error);
                        },
                        onProgress: function(bytesUploaded, bytesTotal) {
                            const percentage = ((bytesUploaded / bytesTotal) * 100).toFixed(0);
                            videoProgressBar.style.width = percentage + '%';
                            videoProgressText.innerText = percentage + '%';
                        },
                        onSuccess: async function() {
                            try {
                                const saveResponse = await fetch('{{ route("partner.packages.save-promo-video", $package->slug) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': CSRF,
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({ video_id: video_id, library_id: library_id })
                                });
                                const saveData = await saveResponse.json();
                                if (saveData.success) {
                                    videoProgressContainer.classList.add('hidden');
                                    showToast('Video subido correctamente');
                                    setTimeout(() => location.reload(), 1000);
                                }
                            } catch (err) {
                                console.error('Save error:', err);
                            }
                        }
                    });
                    upload.findPreviousUploads().then(function(previousUploads) {
                        if (previousUploads.length) {
                            upload.resumeFromPreviousUpload(previousUploads[0]);
                        }
                        upload.start();
                    });
                } catch (error) {
                    console.error('Error:', error);
                    videoProgressContainer.classList.add('hidden');
                    alert('Error al iniciar la subida del video');
                }
            });
        }
        function deletePromoVideo() {
            if (!confirm('¿Eliminar el video promocional?')) return;
            const input = document.querySelector('input[name="promo_video_url"]');
            if(input) input.value = '';
            const infoEl = document.getElementById('video-uploaded-info');
            if (infoEl) infoEl.remove();
            showToast('Video eliminado. Guarda los cambios para confirmar.');
        }
        function toggleVideoSource(type) {
            if(type === 'upload') {
                document.getElementById('video-source-upload').classList.remove('hidden');
                document.getElementById('video-source-url').classList.add('hidden');
                document.getElementById('btn-vid-upload').classList.add('text-gold-400', 'border-b-2', 'border-gold-400');
                document.getElementById('btn-vid-upload').classList.remove('text-gray-500');
                document.getElementById('btn-vid-url').classList.remove('text-gold-400', 'border-b-2', 'border-gold-400');
                document.getElementById('btn-vid-url').classList.add('text-gray-500');
            } else {
                document.getElementById('video-source-upload').classList.add('hidden');
                document.getElementById('video-source-url').classList.remove('hidden');
                document.getElementById('btn-vid-url').classList.add('text-gold-400', 'border-b-2', 'border-gold-400');
                document.getElementById('btn-vid-url').classList.remove('text-gray-500');
                document.getElementById('btn-vid-upload').classList.remove('text-gold-400', 'border-b-2', 'border-gold-400');
                document.getElementById('btn-vid-upload').classList.add('text-gray-500');
            }
        }

        // Courses Filtering and Calculation
        const availableCoursesData = @json($availableCourses->map(function($c) { return ['id' => $c->id, 'price' => $c->display_price]; })->keyBy('id'));

        function filterCourses(query) {
            document.querySelectorAll('.course-card').forEach(card => {
                card.style.display = card.dataset.title.includes(query.toLowerCase()) ? '' : 'none';
            });
        }

        function updateSelectedCourses() {
            let count = 0;
            let totalValue = 0;

            document.querySelectorAll('.course-card').forEach(card => {
                const cb = card.querySelector('.course-checkbox');
                card.classList.toggle('selected', cb.checked);

                if(cb.checked) {
                    count++;
                    const cData = availableCoursesData[cb.value];
                    if(cData) totalValue += parseFloat(cData.price);
                }
            });

            document.getElementById('selected-count').textContent = count;
            document.getElementById('total-original-value').textContent = '$' + totalValue.toFixed(2);
            updateDiscount(totalValue);
        }

        function updateDiscount(totalVal = null) {
            if(totalVal === null) {
                totalVal = 0;
                document.querySelectorAll('.course-checkbox:checked').forEach(cb => {
                    const cData = availableCoursesData[cb.value];
                    if(cData) totalVal += parseFloat(cData.price);
                });
                document.getElementById('total-original-value').textContent = '$' + totalVal.toFixed(2);
            }

            const price = parseFloat(document.getElementById('pkg-price').value) || 0;
            const salePrice = parseFloat(document.getElementById('pkg-sale-price').value) || 0;
            const badge = document.getElementById('discount-badge');

            let finalPrice = salePrice > 0 ? salePrice : price;

            if (totalVal > 0 && finalPrice < totalVal) {
                const pct = Math.round(((totalVal - finalPrice) / totalVal) * 100);
                badge.textContent = '¡Ahorras un ' + pct + '% comparado con comprar cada curso!';
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        // Close dropdown on outside click
        document.addEventListener('click', e => {
            const dropdown = document.getElementById('status-dropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                document.getElementById('status-dropdown-menu').classList.add('hidden');
            }
        });

        // PRICING MODE TOGGLE
        function togglePricingMode(mode) {
            const simpleView = document.getElementById('pricing-simple');
            const subscriptionView = document.getElementById('pricing-subscription');

            // Hide all
            if(simpleView) simpleView.classList.add('hidden');
            if(subscriptionView) subscriptionView.classList.add('hidden');

            // Show selected
            if (mode === 'one-time' && simpleView) {
                simpleView.classList.remove('hidden');
            } else if (mode === 'subscription' && subscriptionView) {
                subscriptionView.classList.remove('hidden');
            }
        }

        // Initialize tabs
        switchTab('general');
        updateSelectedCourses();

        // Initialize pricing view
        const checkedPricingType = document.querySelector('input[name="pricing_type"]:checked');
        if (checkedPricingType) {
            togglePricingMode(checkedPricingType.value);
        }
    </script>
</body>
</html>
