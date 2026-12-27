<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Editor de Prompt - Panel de Socios Elitmaster Academy">
    <title>{{ $prompt->title ?? 'Nuevo Prompt' }} - Editar Prompt - {{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}</title>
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
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: { 400: '#ffc800', 500: '#e6b400', 600: '#cca000' },
                        dark: { bg: '#0f172a', card: '#1e293b', hover: '#334155', border: '#334155', panel: '#162032', input: '#1e293b', code: '#020617' },
                        ai: {
                            chatgpt: '#10a37f',
                            midjourney: '#3b82f6',
                            active: '#22c55e'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                        mono: ['Fira Code', 'monospace'],
                    }
                }
            }
        }
    </script>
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
        .toggle-checkbox:checked {
            right: 0;
            border-color: #ffc800;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #ffc800;
        }
        .rich-editor-content {
            min-height: 150px;
            outline: none;
        }
        .rich-editor-content ul { list-style-type: disc; margin-left: 1.5rem; }
        .rich-editor-content ol { list-style-type: decimal; margin-left: 1.5rem; }
        .rich-editor-content h1 { font-size: 1.5rem; font-weight: bold; margin-bottom: 0.5rem; }
        .rich-editor-content h2 { font-size: 1.25rem; font-weight: bold; margin-bottom: 0.5rem; }
        .rich-editor-content a { color: #ffc800; text-decoration: underline; }
        .rich-editor-content img { max-width: 100%; border-radius: 0.5rem; margin: 1rem 0; }
        .rich-editor-content blockquote { border-left: 4px solid #ffc800; padding-left: 1rem; color: #9ca3af; font-style: italic; }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased overflow-hidden h-screen flex selection:bg-gold-400 selection:text-black">
    @php
        $user = auth()->user();
    @endphp
    <aside id="sidebar-mini" class="w-20 bg-dark-bg border-r border-dark-border flex flex-col items-center py-6 z-20 hidden md:flex">
        <a href="{{ route('partner.dashboard') }}" class="w-10 h-10 bg-black rounded-xl flex items-center justify-center text-black font-bold text-xl mb-8 hover:scale-110 transition-transform overflow-hidden border border-dark-border">
            <img src="{{ $faviconUrl }}" alt="{{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}" class="w-full h-full object-cover">
        </a>
        <nav class="flex-1 space-y-4 w-full flex flex-col items-center">
            <a href="{{ route('partner.prompts.index') }}" class="w-10 h-10 rounded-lg flex items-center justify-center text-gold-400 bg-gold-400/10 transition-colors" title="Volver a mis prompts">
                <ion-icon name="arrow-back" class="text-xl"></ion-icon>
            </a>
            <div class="w-8 h-px bg-dark-border my-2"></div>
            <button onclick="switchTab('general')" id="tab-general" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-white bg-dark-hover hover:bg-gold-400 hover:text-black transition-all active-tab-indicator relative">
                <ion-icon name="settings-outline" class="text-xl"></ion-icon>
            </button>
            <button onclick="switchTab('prompt')" id="tab-prompt" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-gray-500 hover:bg-dark-hover hover:text-white transition-all">
                <ion-icon name="terminal-outline" class="text-xl"></ion-icon>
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
                <a href="{{ route('partner.prompts.index') }}" class="md:hidden text-gray-400"><ion-icon name="arrow-back"></ion-icon></a>
                <div>
                    <h1 class="text-lg font-bold text-white flex items-center gap-2">
                        <span id="header-title">{{ $prompt->title ?? 'Nuevo Prompt' }}</span>
                        @if($prompt->aiModel ?? false)
                        <span class="px-2 py-0.5 rounded text-[10px] bg-blue-500/20 text-blue-500 font-bold border border-blue-500/30 uppercase">{{ $prompt->aiModel->name }}</span>
                        @endif
                    </h1>
                    <p class="text-xs text-gray-500">Último guardado: {{ $prompt->updated_at?->diffForHumans() ?? 'Nunca' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if(in_array($prompt->status, ['published', 'active']))
                <a href="{{ route('prompts.show', $prompt->slug) }}" target="_blank" class="px-4 py-2 text-xs font-bold text-gray-400 hover:text-white bg-dark-card border border-dark-border rounded-lg transition-colors hidden sm:block">Previsualizar</a>
                @endif
                <button onclick="saveChanges()" id="save-btn" class="px-5 py-2 text-xs font-bold text-black bg-gold-400 hover:bg-gold-500 rounded-lg shadow-lg shadow-gold-400/20 transition-all flex items-center gap-2">
                    <ion-icon name="save"></ion-icon> Guardar Cambios
                </button>

                <div class="relative" id="status-dropdown">
                    <button onclick="toggleStatusDropdown()" type="button" class="px-4 py-2 text-xs font-bold bg-dark-card border border-dark-border text-gray-400 hover:text-white rounded-lg transition-colors flex items-center gap-2">
                        <ion-icon name="rocket"></ion-icon>
                        <span class="hidden sm:inline">Estado</span>
                        <ion-icon name="chevron-down" class="text-xs"></ion-icon>
                    </button>
                    <div id="status-dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden z-50">
                        @if(in_array($prompt->status, ['published', 'active']))
                            <div class="p-3 border-b border-dark-border">
                                <span class="text-green-400 text-xs font-bold flex items-center gap-2">
                                    <ion-icon name="checkmark-circle"></ion-icon> Publicado
                                </span>
                            </div>
                            <button type="button" onclick="changeStatus('draft')" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                                <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                                Convertir a Borrador
                            </button>
                        @elseif($prompt->status === 'pending')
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
                                        <p class="text-xs text-gray-500">Se publicará inmediatamente</p>
                                    </div>
                                </button>
                            @else
                                <button type="button" onclick="submitForReview()" class="w-full text-left px-4 py-3 text-sm text-gold-400 hover:bg-gold-400/10 transition-colors flex items-center gap-3 border-b border-dark-border">
                                    <ion-icon name="send" class="text-lg"></ion-icon>
                                    <div>
                                        <span class="font-bold">Enviar a Revisión</span>
                                        <p class="text-xs text-gray-500">Un admin revisará tu prompt</p>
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

            @include('partner.prompts.partials.tab-general')
            @include('partner.prompts.partials.tab-prompt')
            @include('partner.prompts.partials.tab-pricing')
        </main>
    </div>


    <div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl transform translate-y-20 opacity-0 transition-all duration-300 flex items-center gap-3 z-50">
        <ion-icon name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
        <span class="font-bold text-sm">Prompt guardado correctamente</span>
    </div>


    @include('partner.prompts.partials.scripts')
</body>
</html>
