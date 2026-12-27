<div class="max-w-6xl mx-auto py-12 px-4 sm:px-6 lg:px-8">

    <style>
        .legal-content h1 { font-size: 1.875rem; font-weight: 700; color: #fff; margin-top: 2rem; margin-bottom: 1rem; }
        .legal-content h2 { font-size: 1.5rem; font-weight: 700; color: #fff; margin-top: 1.75rem; margin-bottom: 0.75rem; border-bottom: 1px solid #334155; padding-bottom: 0.5rem; }
        .legal-content h3 { font-size: 1.25rem; font-weight: 600; color: #e2e8f0; margin-top: 1.5rem; margin-bottom: 0.5rem; }
        .legal-content h4 { font-size: 1.125rem; font-weight: 600; color: #cbd5e1; margin-top: 1.25rem; margin-bottom: 0.5rem; }
        .legal-content p { margin-bottom: 1rem; line-height: 1.75; }
        .legal-content strong, .legal-content b { font-weight: 600; color: #e2e8f0; }
        .legal-content em, .legal-content i { font-style: italic; }
        .legal-content a { color: #ffc800; text-decoration: underline; transition: color 0.2s; }
        .legal-content a:hover { color: #ffd633; }
        .legal-content ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
        .legal-content ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1rem; }
        .legal-content li { margin-bottom: 0.5rem; }
        .legal-content blockquote { border-left: 4px solid #ffc800; padding-left: 1rem; margin: 1.5rem 0; color: #94a3b8; font-style: italic; background: rgba(255, 200, 0, 0.05); padding: 1rem; border-radius: 0 0.5rem 0.5rem 0; }
        .legal-content hr { border: 0; border-top: 1px solid #334155; margin: 2rem 0; }
        .legal-content code { background: #0f172a; padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-family: monospace; font-size: 0.875rem; color: #ffc800; }
        .legal-content pre { background: #0f172a; padding: 1rem; border-radius: 0.5rem; overflow-x: auto; margin: 1rem 0; }
        .legal-content pre code { background: transparent; padding: 0; }

        /* Estilos para tablas */
        .legal-content table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; border: 1px solid #334155; border-radius: 0.5rem; overflow: hidden; }
        .legal-content thead { background: #1e293b; }
        .legal-content th { padding: 0.75rem 1rem; text-align: left; font-weight: 600; color: #fff; border-bottom: 2px solid #ffc800; }
        .legal-content td { padding: 0.75rem 1rem; border-bottom: 1px solid #334155; color: #cbd5e1; }
        .legal-content tbody tr:hover { background: rgba(255, 200, 0, 0.05); }
        .legal-content tbody tr:last-child td { border-bottom: none; }

        /* Imágenes */
        .legal-content img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 1rem 0; }
    </style>

    <div class="mb-10 text-center md:text-left">
        <span class="text-gold-400 text-xs font-bold uppercase tracking-widest mb-2 block">Protección de Datos</span>
        <h1 class="text-3xl md:text-4xl font-display font-bold text-white">{{ $title }}</h1>
        <p class="text-gray-400 mt-2 text-sm">Tu privacidad y confianza son importantes para nosotros.</p>
    </div>
    <div class="flex flex-col lg:flex-row gap-8 items-start">
        <aside class="w-full lg:w-64 flex-shrink-0 bg-dark-card border border-dark-border rounded-xl p-4 sticky top-6">
            <nav class="space-y-1">
                <a href="{{ route('legal.terms') }}" wire:navigate class="legal-link block px-4 py-3 text-sm font-medium border-l-2 transition-all {{ request()->routeIs('legal.terms') ? 'border-gold-400 text-gold-400 bg-gold-400/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-dark-hover' }}">
                    Términos de Servicio
                </a>
                <a href="{{ route('legal.privacy') }}" wire:navigate class="legal-link block px-4 py-3 text-sm font-medium border-l-2 transition-all {{ request()->routeIs('legal.privacy') ? 'border-gold-400 text-gold-400 bg-gold-400/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-dark-hover' }}">
                    Política de Privacidad
                </a>
                <a href="{{ route('legal.refund') }}" wire:navigate class="legal-link block px-4 py-3 text-sm font-medium border-l-2 transition-all {{ request()->routeIs('legal.refund') ? 'border-gold-400 text-gold-400 bg-gold-400/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-dark-hover' }}">
                    Política de Reembolso
                </a>
                <a href="{{ route('legal.partners') }}" wire:navigate class="legal-link block px-4 py-3 text-sm font-medium border-l-2 transition-all {{ request()->routeIs('legal.partners') ? 'border-gold-400 text-gold-400 bg-gold-400/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-dark-hover' }}">
                    Política de Socios
                </a>
            </nav>
        </aside>
        <div class="flex-1 bg-dark-card border border-dark-border rounded-2xl p-8 shadow-lg">
            <div class="legal-content text-sm leading-relaxed text-gray-400">
                {!! $content !!}
            </div>
        </div>
    </div>
</div>

