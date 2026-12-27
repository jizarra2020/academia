@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-12 px-4">
    <div class="bg-gradient-to-br from-[#1e293b] to-[#0f172a] border border-red-500/30 rounded-2xl p-8 md:p-12 text-center relative overflow-hidden shadow-2xl">

        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-red-500 to-transparent"></div>
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-red-500/10 blur-3xl rounded-full"></div>
        <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-orange-500/10 blur-3xl rounded-full"></div>

        <div class="relative z-10">

            <div class="w-20 h-20 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-6 text-red-400 border border-red-500/30 animate-pulse">
                <ion-icon wire:ignore name="ban" class="text-4xl"></ion-icon>
            </div>


            <h1 class="text-2xl md:text-3xl font-display font-bold text-white mb-3">
                Límite de Descargas Alcanzado
            </h1>

            <p class="text-gray-400 mb-6">
                Has alcanzado tu límite de <span class="text-white font-bold">{{ $dailyLimit }} descargas diarias</span> con tu plan actual.
            </p>


            <div class="bg-dark-card border border-dark-border rounded-xl p-6 mb-8">
                <p class="text-sm text-gray-500 mb-3">Tus descargas se restablecerán en:</p>
                <div class="flex items-center justify-center gap-4" id="countdown-container" data-total-seconds="{{ $totalSeconds }}">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-dark-hover rounded-xl flex items-center justify-center border border-dark-border">
                            <span id="hours" class="text-2xl font-bold text-[#ffc800]">{{ str_pad($hours, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 block">Horas</span>
                    </div>
                    <span class="text-2xl text-gray-600">:</span>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-dark-hover rounded-xl flex items-center justify-center border border-dark-border">
                            <span id="minutes" class="text-2xl font-bold text-[#ffc800]">{{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 block">Minutos</span>
                    </div>
                    <span class="text-2xl text-gray-600">:</span>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-dark-hover rounded-xl flex items-center justify-center border border-dark-border">
                            <span id="seconds" class="text-2xl font-bold text-[#ffc800]">00</span>
                        </div>
                        <span class="text-xs text-gray-500 mt-1 block">Segundos</span>
                    </div>
                </div>
            </div>


            <div class="bg-gradient-to-br from-[#ffc800]/10 to-yellow-600/5 border border-[#ffc800]/30 rounded-xl p-6 mb-6">
                <div class="flex items-center justify-center gap-2 mb-3">
                    <ion-icon wire:ignore name="rocket" class="text-[#ffc800] text-xl"></ion-icon>
                    <h3 class="text-lg font-bold text-white">¿Necesitas más descargas?</h3>
                </div>
                <p class="text-sm text-gray-400 mb-4">
                    Obtén descargas <strong class="text-[#ffc800]">ILIMITADAS</strong>, sin countdown, y acceso a contenido premium.
                </p>
                <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center gap-2 w-full py-3 bg-[#ffc800] hover:bg-yellow-300 text-black font-bold rounded-xl transition-all shadow-[0_0_20px_rgba(255,200,0,0.3)] hover:shadow-[0_0_30px_rgba(255,200,0,0.5)]">
                    <ion-icon wire:ignore name="diamond" class="text-xl"></ion-icon>
                    Ver Planes Premium
                </a>
            </div>


            @if($currentPlan)
            <div class="text-center text-xs text-gray-500 mb-6">
                Tu plan actual: <span class="text-white font-medium">{{ $currentPlan->name }}</span>
                <span class="mx-2">•</span>
                Límite: <span class="text-white">{{ $dailyLimit }} descargas/día</span>
            </div>
            @endif


            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('recursos.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-800 hover:bg-gray-700 border border-gray-700 text-white font-medium rounded-xl transition-all">
                    <ion-icon wire:ignore name="library" class="text-lg"></ion-icon>
                    Ir a la Biblioteca
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-dark-hover border border-dark-border text-gray-400 hover:text-white font-medium rounded-xl transition-all">
                    <ion-icon wire:ignore name="home" class="text-lg"></ion-icon>
                    Volver al Inicio
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('countdown-container');
        let totalSeconds = parseInt(container.dataset.totalSeconds) || 0;

        const hoursEl = document.getElementById('hours');
        const minutesEl = document.getElementById('minutes');
        const secondsEl = document.getElementById('seconds');

        function updateCountdown() {
            if (totalSeconds <= 0) {
                window.location.reload();
                return;
            }

            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            hoursEl.textContent = String(hours).padStart(2, '0');
            minutesEl.textContent = String(minutes).padStart(2, '0');
            secondsEl.textContent = String(seconds).padStart(2, '0');

            totalSeconds--;
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    });
</script>
@endsection
