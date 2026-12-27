<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Editor de Curso - Panel de Socios Elitmaster Academy">
    <title>@yield('title', 'Editar Curso') - {{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}</title>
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
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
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
        .lesson-item {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }
        .lesson-item .lesson-drag-handle {
            opacity: 0.4;
            transition: opacity 0.2s, color 0.2s;
        }
        .lesson-item:hover .lesson-drag-handle {
            opacity: 1;
        }
        .lesson-item .lesson-drag-handle:hover {
            color: #ffc800 !important;
        }
        .module-drag-handle {
            cursor: move !important;
        }
        .module-drag-handle:hover {
            color: #ffc800 !important;
        }
        .sortable-ghost { opacity: 0.4; }
        .sortable-drag {
            opacity: 0.8;
            background-color: rgba(255, 200, 0, 0.1);
            border-color: #ffc800;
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
        .prose-invert { color: #d1d5db; }
        .prose-invert h1, .prose-invert h2, .prose-invert h3 { color: #ffffff; }
        .prose-invert a { color: #ffc800; }
        .prose-invert strong { color: #ffffff; font-weight: 600; }
        .prose-invert ul { list-style-type: disc; margin-left: 1.5rem; margin-top: 0.5rem; margin-bottom: 0.5rem; }
        .prose-invert ol { list-style-type: decimal; margin-left: 1.5rem; margin-top: 0.5rem; margin-bottom: 0.5rem; }
        .prose-invert li { margin-top: 0.25rem; margin-bottom: 0.25rem; }
        .toggle-checkbox:checked {
            right: 0;
            border-color: #ffc800;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #ffc800;
        }
        .plan-radio:checked + div {
            border-color: #ffc800;
            background-color: rgba(255, 200, 0, 0.05);
        }
        .plan-radio:checked + div .check-icon {
            opacity: 1;
        }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased overflow-hidden h-screen flex selection:bg-gold-400 selection:text-black">
    @yield('content')
</body>
</html>
