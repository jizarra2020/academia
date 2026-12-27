@extends('layouts.admin')
@section('content')
<style>
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: #0f172a; }
    ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
</style>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-white font-display">Notificaciones</h1>
        <p class="text-sm text-gray-500">Centro de notificaciones del sistema</p>
    </div>
    @if($counts['unread'] > 0)
    <form action="{{ route('admin.notifications.read-all') }}" method="POST">
        @csrf
        <button type="submit" class="bg-dark-card hover:bg-dark-hover border border-dark-border text-gray-300 hover:text-white font-bold py-2.5 px-4 rounded-lg flex items-center gap-2 transition-all">
            <ion-icon name="checkmark-done-outline" class="text-lg"></ion-icon>
            <span>Marcar todas como leídas</span>
        </button>
    </form>
    @endif
</div>
<div class="flex flex-wrap gap-2 mb-6">
    @php
        $filters = [
            'all' => ['label' => 'Todas', 'icon' => 'notifications-outline', 'color' => 'gray'],
            'system' => ['label' => 'Sistema', 'icon' => 'cog-outline', 'color' => 'gray'],
            'user' => ['label' => 'Usuarios', 'icon' => 'person-outline', 'color' => 'blue'],
            'sale' => ['label' => 'Ventas', 'icon' => 'cart-outline', 'color' => 'green'],
            'verification' => ['label' => 'Verificaciones', 'icon' => 'shield-checkmark-outline', 'color' => 'orange'],
            'content' => ['label' => 'Contenido', 'icon' => 'document-outline', 'color' => 'purple'],
        ];
    @endphp
    @foreach($filters as $key => $filter)
        <a href="{{ route('admin.notifications.index', ['type' => $key]) }}" 
           class="flex items-center gap-2 px-4 py-2 rounded-lg border transition-all {{ ($type ?? 'all') === $key ? 'bg-gold-400/10 border-gold-400 text-gold-400' : 'bg-dark-card border-dark-border text-gray-400 hover:border-gray-600 hover:text-white' }}">
            <ion-icon name="{{ $filter['icon'] }}"></ion-icon>
            <span class="text-sm font-medium">{{ $filter['label'] }}</span>
            @if($counts[$key] > 0)
                <span class="bg-{{ $filter['color'] }}-500/20 text-{{ $filter['color'] }}-400 text-xs font-bold px-2 py-0.5 rounded-full">{{ $counts[$key] }}</span>
            @endif
        </a>
    @endforeach
</div>
<div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
    @if($counts['unread'] > 0)
    <div class="px-4 py-3 bg-gold-400/5 border-b border-dark-border flex items-center gap-2">
        <ion-icon name="alert-circle" class="text-gold-400"></ion-icon>
        <span class="text-sm text-gold-400 font-medium">Tienes {{ $counts['unread'] }} notificación{{ $counts['unread'] > 1 ? 'es' : '' }} sin leer</span>
    </div>
    @endif
    <div class="divide-y divide-dark-border">
        @forelse($notifications as $notification)
            @php
                $data = $notification->data;
                $type = class_basename($notification->type);
                $icon = match(true) {
                    str_contains($type, 'User') => 'person-outline',
                    str_contains($type, 'Verification') => 'shield-checkmark-outline',
                    str_contains($type, 'Sale'), str_contains($type, 'Transaction') => 'cart-outline',
                    str_contains($type, 'Content'), str_contains($type, 'Prompt'), str_contains($type, 'Course') => 'document-outline',
                    default => 'notifications-outline',
                };
                $color = match(true) {
                    str_contains($type, 'User') => 'blue',
                    str_contains($type, 'Verification') => 'orange',
                    str_contains($type, 'Sale'), str_contains($type, 'Transaction') => 'green',
                    str_contains($type, 'Content'), str_contains($type, 'Prompt'), str_contains($type, 'Course') => 'purple',
                    default => 'gray',
                };
            @endphp
            <div class="p-4 flex items-start gap-4 {{ !$notification->read_at ? 'bg-dark-hover/30' : '' }} hover:bg-dark-hover/50 transition-colors">
                <div class="p-2.5 bg-{{ $color }}-500/10 rounded-lg text-{{ $color }}-400 shrink-0">
                    <ion-icon name="{{ $icon }}" class="text-xl"></ion-icon>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-white {{ !$notification->read_at ? '' : 'opacity-70' }}">
                                {{ $data['title'] ?? $type }}
                            </h3>
                            <p class="text-sm text-gray-400 mt-1">{{ $data['message'] ?? $data['body'] ?? '' }}</p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                            @if(!$notification->read_at)
                                <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                            @endif
                        </div>
                    </div>
                    @if(isset($data['action_url']))
                        <a href="{{ $data['action_url'] }}" class="inline-flex items-center gap-1 mt-2 text-xs text-gold-400 hover:text-gold-300 font-medium">
                            <ion-icon name="arrow-forward-outline"></ion-icon>
                            {{ $data['action_text'] ?? 'Ver detalles' }}
                        </a>
                    @endif
                </div>
                @if(!$notification->read_at)
                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="p-2 text-gray-500 hover:text-white hover:bg-dark-bg rounded-lg transition-colors" title="Marcar como leída">
                        <ion-icon name="checkmark-outline"></ion-icon>
                    </button>
                </form>
                @endif
            </div>
        @empty
            <div class="p-12 text-center">
                <ion-icon name="notifications-off-outline" class="text-5xl text-gray-600 mb-4"></ion-icon>
                <p class="text-gray-500">No hay notificaciones</p>
            </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="p-4 border-t border-dark-border">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
