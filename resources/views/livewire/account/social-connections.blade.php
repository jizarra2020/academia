<div>
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold text-white mb-2">Conexiones Sociales</h1>
        <p class="text-gray-400">Conecta o desconecta tus accesos con Google y Facebook desde un solo lugar.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-500/30 bg-green-500/10 px-5 py-4 text-sm text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-4 text-sm text-red-300">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        @foreach ($providers as $provider)
            <section class="bg-dark-card border border-dark-border rounded-2xl p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl border border-dark-border bg-dark-bg flex items-center justify-center text-2xl text-white">
                            <ion-icon wire:ignore name="{{ $provider['icon'] }}"></ion-icon>
                        </div>
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <h2 class="text-lg font-bold text-white">{{ $provider['name'] }}</h2>
                                @if ($provider['connected'])
                                    <span class="inline-flex items-center rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-green-300">
                                        Conectado
                                    </span>
                                @elseif (! $provider['enabled'])
                                    <span class="inline-flex items-center rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-yellow-300">
                                        Desactivado
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-dark-border bg-dark-bg px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-gray-400">
                                        Disponible
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm text-gray-400 leading-relaxed">
                                {{ $provider['description'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="text-xs text-gray-500">
                        @if ($provider['connected'])
                            Esta red está lista para usarse como método de acceso.
                        @elseif (! $provider['enabled'])
                            La app no está habilitada en la configuración del sistema.
                        @else
                            Puedes conectarla ahora para usarla en futuros inicios de sesión.
                        @endif
                    </div>

                    <div class="flex gap-3">
                        @if ($provider['connected'])
                            <form method="POST" action="{{ route('account.social.disconnect', $provider['key']) }}">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    @disabled(! $provider['can_disconnect'])
                                    onclick="return confirm('¿Deseas desconectar {{ $provider['name'] }} de tu cuenta?')"
                                    class="inline-flex items-center justify-center rounded-xl border px-5 py-2.5 text-sm font-bold transition-colors {{ $provider['can_disconnect'] ? 'border-red-500/40 text-red-300 hover:bg-red-500 hover:text-white' : 'border-dark-border text-gray-500 cursor-not-allowed' }}"
                                >
                                    Desconectar
                                </button>
                            </form>
                        @else
                            <a
                                href="{{ $provider['enabled'] ? route('account.social.connect', $provider['key']) : '#' }}"
                                class="inline-flex items-center justify-center rounded-xl px-5 py-2.5 text-sm font-bold transition-colors {{ $provider['enabled'] ? 'bg-gold-400 text-black hover:bg-gold-500' : 'bg-dark-bg border border-dark-border text-gray-500 cursor-not-allowed pointer-events-none' }}"
                            >
                                Conectar
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endforeach
    </div>

    <div class="mt-8 rounded-2xl border border-dark-border bg-dark-card px-6 py-5">
        <h3 class="text-sm font-bold uppercase tracking-wide text-white mb-2">Importante</h3>
        <p class="text-sm text-gray-400 leading-relaxed">
            Para evitar perder acceso, solo permitimos desconectar una red si tu cuenta todavía conserva otra conexión social activa.
        </p>
    </div>
</div>
