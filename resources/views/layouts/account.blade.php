@extends('layouts.app')

@section('content')
<div class="flex w-full gap-8">
    <aside class="w-full lg:w-64 flex-shrink-0 hidden lg:block">
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 sticky top-28">
            <div class="flex flex-col items-center mb-8 border-b border-dark-border pb-6">
                <div class="relative mb-3">
                    <img src="{{ auth()->user()->profile_photo_url }}" class="w-20 h-20 rounded-full object-cover border-4 border-dark-bg shadow-lg">
                    @if(auth()->user()->plan_id)
                        <div class="absolute bottom-0 right-0 bg-gold-400 text-black text-[10px] font-bold px-2 py-0.5 rounded-full border-2 border-dark-card">PRO</div>
                    @endif
                </div>
                <h3 class="text-white font-bold text-lg text-center">{{ auth()->user()->name }}</h3>
                <p class="text-xs text-gray-400">Miembro desde {{ auth()->user()->created_at->format('Y') }}</p>
            </div>
            <nav class="space-y-1">
                <a wire:navigate href="{{ route('account.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('account.index') ? 'bg-dark-hover/50 text-gold-400 border-l-4 border-gold-400 rounded-r-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} font-medium text-sm transition-all group">
                    <ion-icon wire:ignore name="person" class="{{ request()->routeIs('account.index') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon> Mi Perfil
                </a>
                <a wire:navigate href="{{ route('account.purchases') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('account.purchases') ? 'bg-dark-hover/50 text-gold-400 border-l-4 border-gold-400 rounded-r-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} font-medium text-sm transition-all group">
                    <ion-icon wire:ignore name="card" class="{{ request()->routeIs('account.purchases') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon> Mis Compras
                </a>
                <a wire:navigate href="{{ route('account.courses') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('account.courses') ? 'bg-dark-hover/50 text-gold-400 border-l-4 border-gold-400 rounded-r-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} font-medium text-sm transition-all group">
                    <ion-icon wire:ignore name="school" class="{{ request()->routeIs('account.courses') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon> Mis Cursos
                </a>
                <a wire:navigate href="{{ route('account.messages') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('account.messages') ? 'bg-dark-hover/50 text-gold-400 border-l-4 border-gold-400 rounded-r-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} font-medium text-sm transition-all group">
                    <ion-icon wire:ignore name="chatbubble" class="{{ request()->routeIs('account.messages') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon> Mis Mensajes
                </a>
                <a wire:navigate href="{{ route('account.settings') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('account.settings') ? 'bg-dark-hover/50 text-gold-400 border-l-4 border-gold-400 rounded-r-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} font-medium text-sm transition-all group">
                    <ion-icon wire:ignore name="settings" class="{{ request()->routeIs('account.settings') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon> Configuración
                </a>
                <a wire:navigate href="{{ route('account.social-connections') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('account.social-connections') ? 'bg-dark-hover/50 text-gold-400 border-l-4 border-gold-400 rounded-r-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} font-medium text-sm transition-all group">
                    <ion-icon wire:ignore name="link" class="{{ request()->routeIs('account.social-connections') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon> Conexiones Sociales
                </a>
                <div class="pt-4 mt-4 border-t border-dark-border">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-500/10 rounded-lg font-medium text-sm transition-all">
                            <ion-icon wire:ignore name="log-out"></ion-icon> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </aside>
    <main class="flex-1 min-w-0">

        <div class="lg:hidden mb-6" x-data="{ open: false }">
            <button @click="open = !open" class="w-full bg-dark-card border border-dark-border p-4 rounded-xl flex items-center justify-between text-white font-bold">
                <span class="flex items-center gap-2"><ion-icon wire:ignore name="menu"></ion-icon> Menú de Perfil</span>
                <ion-icon wire:ignore :name="open ? 'chevron-up' : 'chevron-down'"></ion-icon>
            </button>
            <div x-show="open" class="mt-2 bg-dark-card border border-dark-border rounded-xl p-2 space-y-1">
               <a wire:navigate href="{{ route('account.index') }}" class="block px-4 py-3 {{ request()->routeIs('account.index') ? 'bg-dark-hover text-gold-400' : 'text-gray-400 hover:text-white hover:bg-dark-hover' }} rounded-lg text-sm font-bold">Mi Perfil</a>
               <a wire:navigate href="{{ route('account.purchases') }}" class="block px-4 py-3 {{ request()->routeIs('account.purchases') ? 'bg-dark-hover text-gold-400' : 'text-gray-400 hover:text-white hover:bg-dark-hover' }} rounded-lg text-sm">Mis Compras</a>
               <a wire:navigate href="{{ route('account.courses') }}" class="block px-4 py-3 {{ request()->routeIs('account.courses') ? 'bg-dark-hover text-gold-400' : 'text-gray-400 hover:text-white hover:bg-dark-hover' }} rounded-lg text-sm">Mis Cursos</a>
               <a wire:navigate href="{{ route('account.messages') }}" class="block px-4 py-3 {{ request()->routeIs('account.messages') ? 'bg-dark-hover text-gold-400' : 'text-gray-400 hover:text-white hover:bg-dark-hover' }} rounded-lg text-sm">Mis Mensajes</a>
               <a wire:navigate href="{{ route('account.settings') }}" class="block px-4 py-3 {{ request()->routeIs('account.settings') ? 'bg-dark-hover text-gold-400' : 'text-gray-400 hover:text-white hover:bg-dark-hover' }} rounded-lg text-sm">Configuración</a>
               <a wire:navigate href="{{ route('account.social-connections') }}" class="block px-4 py-3 {{ request()->routeIs('account.social-connections') ? 'bg-dark-hover text-gold-400' : 'text-gray-400 hover:text-white hover:bg-dark-hover' }} rounded-lg text-sm">Conexiones Sociales</a>
            </div>
        </div>

        @yield('account_content', $slot ?? '')

    </main>
</div>
@endsection
