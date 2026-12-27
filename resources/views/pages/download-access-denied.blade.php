@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-12 px-4">
    <div class="bg-gradient-to-br from-[#1e293b] to-[#0f172a] border border-orange-500/30 rounded-2xl p-8 md:p-12 text-center relative overflow-hidden shadow-2xl">

        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-orange-500 to-transparent"></div>
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-orange-500/10 blur-3xl rounded-full"></div>
        <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-yellow-500/10 blur-3xl rounded-full"></div>

        <div class="relative z-10">
            @if($reason === 'vip')

                <div class="w-20 h-20 bg-purple-500/10 rounded-full flex items-center justify-center mx-auto mb-6 text-purple-400 border border-purple-500/30">
                    <ion-icon wire:ignore name="diamond" class="text-4xl"></ion-icon>
                </div>

                <h1 class="text-2xl md:text-3xl font-display font-bold text-white mb-3">
                    Contenido VIP
                </h1>

                <p class="text-gray-400 mb-6">
                    Este recurso está disponible exclusivamente para usuarios con <span class="text-purple-400 font-bold">suscripción VIP</span>.
                </p>

                <div class="bg-purple-500/10 border border-purple-500/20 rounded-xl p-6 mb-8">
                    <h3 class="text-lg font-bold text-white mb-3 flex items-center justify-center gap-2">
                        <ion-icon wire:ignore name="star"></ion-icon>
                        Beneficios VIP
                    </h3>
                    <ul class="text-sm text-gray-400 space-y-2 text-left max-w-sm mx-auto">
                        <li class="flex items-center gap-2">
                            <ion-icon wire:ignore name="checkmark-circle" class="text-purple-400"></ion-icon>
                            Acceso a todos los recursos premium
                        </li>
                        <li class="flex items-center gap-2">
                            <ion-icon wire:ignore name="checkmark-circle" class="text-purple-400"></ion-icon>
                            Descargas ilimitadas
                        </li>
                        <li class="flex items-center gap-2">
                            <ion-icon wire:ignore name="checkmark-circle" class="text-purple-400"></ion-icon>
                            Sin countdown de espera
                        </li>
                        <li class="flex items-center gap-2">
                            <ion-icon wire:ignore name="checkmark-circle" class="text-purple-400"></ion-icon>
                            Soporte prioritario
                        </li>
                    </ul>
                </div>

            @elseif($reason === 'category')

                <div class="w-20 h-20 bg-orange-500/10 rounded-full flex items-center justify-center mx-auto mb-6 text-orange-400 border border-orange-500/30">
                    <ion-icon wire:ignore name="folder-open" class="text-4xl"></ion-icon>
                </div>

                <h1 class="text-2xl md:text-3xl font-display font-bold text-white mb-3">
                    Categoría No Incluida
                </h1>

                <p class="text-gray-400 mb-6">
                    Tu plan actual <span class="text-white font-bold">{{ $currentPlan->name ?? 'Gratuito' }}</span> no incluye acceso a esta categoría de recursos.
                </p>

                <div class="bg-dark-card border border-dark-border rounded-xl p-6 mb-8">
                    <p class="text-sm text-gray-400">
                        Mejora tu suscripción para desbloquear más categorías y acceder a contenido exclusivo.
                    </p>
                </div>

            @else

                <div class="w-20 h-20 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-6 text-red-400 border border-red-500/30">
                    <ion-icon wire:ignore name="lock-closed" class="text-4xl"></ion-icon>
                </div>

                <h1 class="text-2xl md:text-3xl font-display font-bold text-white mb-3">
                    Acceso Denegado
                </h1>

                <p class="text-gray-400 mb-6">
                    {{ $errorMessage ?? 'No tienes permiso para descargar este recurso.' }}
                </p>
            @endif


            <div class="space-y-4">
                <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center gap-2 w-full py-3.5 bg-[#ffc800] hover:bg-yellow-300 text-black font-bold rounded-xl transition-all shadow-[0_0_20px_rgba(255,200,0,0.3)] hover:shadow-[0_0_30px_rgba(255,200,0,0.5)]">
                    <ion-icon wire:ignore name="rocket" class="text-xl"></ion-icon>
                    Ver Planes Disponibles
                </a>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('recursos.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-800 hover:bg-gray-700 border border-gray-700 text-white font-medium rounded-xl transition-all">
                        <ion-icon wire:ignore name="library" class="text-lg"></ion-icon>
                        Ir a la Biblioteca
                    </a>
                    <a href="{{ url()->previous() }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-dark-hover border border-dark-border text-gray-400 hover:text-white font-medium rounded-xl transition-all">
                        <ion-icon wire:ignore name="arrow-back" class="text-lg"></ion-icon>
                        Volver
                    </a>
                </div>
            </div>


            @if($currentPlan)
            <div class="mt-8 pt-6 border-t border-dark-border text-center text-xs text-gray-500">
                Tu plan actual: <span class="text-white font-medium">{{ $currentPlan->name }}</span>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
