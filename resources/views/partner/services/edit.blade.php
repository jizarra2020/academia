<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Editor de Servicio - Panel de Socios Elitmaster Academy">
    <title>{{ $service->title ?? 'Nuevo Servicio' }} - Editar Servicio - {{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}</title>
    @php
        $favicon = \App\Models\Setting::get('site_favicon');
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
        $faviconUrl = $favicon
            ? ($bunnyActive && $pullZone ? $pullZone . '/' . ltrim($favicon, '/') : asset('storage/' . $favicon))
            : asset('assets/images/favicon.png');
        $user = auth()->user();
    @endphp
    <link href="{{ $faviconUrl }}" rel="icon" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/tus-js-client@latest/dist/tus.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: { 400: '#ffc800', 500: '#e6b400', 600: '#cca000' },
                        dark: { bg: '#0f172a', card: '#1e293b', hover: '#334155', border: '#334155', panel: '#162032', input: '#1e293b', code: '#020617' },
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
            min-height: 200px;
            outline: none;
        }
        .rich-editor-content ul { list-style-type: disc; margin-left: 1.5rem; }
        .rich-editor-content ol { list-style-type: decimal; margin-left: 1.5rem; }
        .rich-editor-content h1 { font-size: 1.5rem; font-weight: bold; margin-bottom: 0.5rem; }
        .rich-editor-content h2 { font-size: 1.25rem; font-weight: bold; margin-bottom: 0.5rem; }
        .rich-editor-content p { margin-bottom: 1rem; }
        .table-input {
            background: transparent;
            border: 1px solid transparent;
            width: 100%;
            text-align: center;
            color: white;
            padding: 4px;
            border-radius: 4px;
        }
        .table-input:hover, .table-input:focus {
            border-color: #334155;
            background-color: #0f172a;
            outline: none;
        }
        .table-header-input {
            background: transparent;
            border: none;
            text-align: center;
            color: #e5e7eb;
            font-weight: bold;
            text-transform: uppercase;
            width: 100%;
        }
        .table-header-input:focus {
            outline: 1px solid #ffc800;
            background: #1e293b;
        }
        td.col-hover {
            background-color: rgba(255, 255, 255, 0.02);
        }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        .animate-fade-in-up { animation: fadeInUp 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased overflow-hidden h-screen flex selection:bg-gold-400 selection:text-black">
    <aside id="sidebar-mini" class="w-20 bg-dark-bg border-r border-dark-border flex flex-col items-center py-6 z-20 hidden md:flex">
        <a href="{{ route('partner.dashboard') }}" class="w-10 h-10 bg-black rounded-xl flex items-center justify-center text-black font-bold text-xl mb-8 hover:scale-110 transition-transform overflow-hidden border border-dark-border">
            <img src="{{ $faviconUrl }}" alt="{{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}" class="w-full h-full object-cover">
        </a>
        <nav class="flex-1 space-y-4 w-full flex flex-col items-center">
            <a href="{{ route('partner.services.index') }}" class="w-10 h-10 rounded-lg flex items-center justify-center text-gold-400 bg-gold-400/10 transition-colors" title="Volver a mis servicios">
                <ion-icon name="arrow-back" class="text-xl"></ion-icon>
            </a>
            <div class="w-8 h-px bg-dark-border my-2"></div>
            <button onclick="switchTab('general')" id="tab-general" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-white bg-dark-hover hover:bg-gold-400 hover:text-black transition-all active-tab-indicator relative">
                <ion-icon name="information-circle-outline" class="text-xl"></ion-icon>
            </button>
            <button onclick="switchTab('details')" id="tab-details" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-gray-500 hover:bg-dark-hover hover:text-white transition-all">
                <ion-icon name="document-text-outline" class="text-xl"></ion-icon>
            </button>
            <button onclick="switchTab('packages')" id="tab-packages" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-gray-500 hover:bg-dark-hover hover:text-white transition-all">
                <ion-icon name="grid-outline" class="text-xl"></ion-icon>
            </button>
            <button onclick="switchTab('faq')" id="tab-faq" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center text-gray-500 hover:bg-dark-hover hover:text-white transition-all">
                <ion-icon name="help-circle-outline" class="text-xl"></ion-icon>
            </button>
        </nav>
        <button class="w-10 h-10 rounded-full overflow-hidden border border-gray-600 mt-auto">
             <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
        </button>
    </aside>
    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-dark-bg">
        <header class="h-16 bg-dark-bg border-b border-dark-border flex items-center justify-between px-6 z-10">
            <div class="flex items-center gap-4">
                <a href="{{ route('partner.services.index') }}" class="md:hidden text-gray-400"><ion-icon name="arrow-back"></ion-icon></a>
                <div>
                    <h1 class="text-lg font-bold text-white flex items-center gap-2">
                        <span id="header-title">{{ $service->title ?? 'Nuevo Servicio' }}</span>
                        @php
                            $statusColors = [
                                'public' => 'green',
                                'pending' => 'yellow',
                                'suspended' => 'red',
                                'rejected' => 'red',
                            ];
                            $statusTexts = [
                                'public' => 'Público',
                                'pending' => 'Pendiente',
                                'suspended' => 'Suspendido',
                                'rejected' => 'Rechazado',
                            ];
                            $statusColor = $statusColors[$service->status ?? 'pending'] ?? 'gray';
                            $statusText = $statusTexts[$service->status ?? 'pending'] ?? 'Borrador';
                        @endphp
                        <span id="status-badge" class="px-2 py-0.5 rounded text-[10px] bg-{{ $statusColor }}-500/20 text-{{ $statusColor }}-500 font-bold border border-{{ $statusColor }}-500/30 uppercase">{{ $statusText }}</span>
                    </h1>
                    <p class="text-xs text-gray-500">Último guardado: {{ $service->updated_at?->diffForHumans() ?? 'Nunca' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($service->status === 'public')
                <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="px-4 py-2 text-xs font-bold text-gray-400 hover:text-white bg-dark-card border border-dark-border rounded-lg transition-colors hidden sm:flex items-center gap-2">
                    <ion-icon name="eye-outline"></ion-icon> Ver Pública
                </a>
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
                        @if($service->status === 'public')
                            <div class="p-3 border-b border-dark-border">
                                <span class="text-green-400 text-xs font-bold flex items-center gap-2">
                                    <ion-icon name="checkmark-circle"></ion-icon> Publicado
                                </span>
                            </div>
                            <button type="button" onclick="changeStatus('draft')" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                                <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                                Convertir a Borrador
                            </button>
                        @elseif($service->status === 'pending')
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
                                        <p class="text-xs text-gray-500">Un admin revisará tu servicio</p>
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

            @include('partner.services.partials.tab-general')
            @include('partner.services.partials.tab-details')
            @include('partner.services.partials.tab-packages')
            @include('partner.services.partials.tab-faq')
        </main>
    </div>


    <div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl transform translate-y-20 opacity-0 transition-all duration-300 flex items-center gap-3 z-50">
        <ion-icon name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
        <span class="font-bold text-sm">Servicio guardado correctamente</span>
    </div>


    @include('partner.services.partials.scripts')
</body>
</html>
