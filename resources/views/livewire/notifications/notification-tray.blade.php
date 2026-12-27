<div>
@auth
<div class="relative" x-data="{ open: false }" @click.away="open = false" wire:poll.30s="loadNotifications">

    <button @click="open = !open" class="relative p-2 text-gray-400 hover:text-white transition-colors">
        <ion-icon wire:ignore name="notifications-outline" class="text-2xl"></ion-icon>
        @if($unreadCount > 0)
            <span class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center animate-pulse">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>


    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed sm:absolute top-20 sm:top-full left-4 right-4 sm:left-auto sm:right-0 sm:mt-2 sm:w-80 bg-dark-card border border-gray-700 rounded-xl shadow-2xl z-[100]">


        <div class="p-4 border-b border-gray-700 flex justify-between items-center">
            <h4 class="text-sm font-bold text-white">Notificaciones</h4>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs text-gold-400 hover:text-gold-300 transition-colors">
                    Marcar todas leídas
                </button>
            @endif
        </div>


        <div class="max-h-80 overflow-y-auto">
            @if(count($notifications) > 0)
                @foreach($notifications as $notification)
                    @php
                        $data = $notification['data'];
                        $message = $data['message'] ?? 'Nueva notificación';
                        $title = $data['title'] ?? null;
                        $icon = $data['icon'] ?? 'notifications';
                        $url = $data['url'] ?? null;
                    @endphp
                    <div wire:click="markAsRead('{{ $notification['id'] }}')"
                         class="p-3 border-b border-gray-700/50 hover:bg-dark-hover/30 transition-colors cursor-pointer {{ !$notification['is_read'] ? 'bg-dark-hover/20' : '' }}">
                        <div class="flex gap-3">

                            <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center flex-shrink-0 {{ !$notification['is_read'] ? 'ring-2 ring-gold-400/30' : '' }}">
                                <ion-icon wire:ignore name="{{ $icon }}" class="text-lg {{ !$notification['is_read'] ? 'text-gold-400' : 'text-gray-500' }}"></ion-icon>
                            </div>


                            <div class="flex-1 min-w-0">
                                @if($title)
                                    <h5 class="text-sm font-medium text-white truncate">{{ $title }}</h5>
                                @endif
                                <p class="text-sm text-gray-400 line-clamp-2">{{ $message }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $notification['time_ago'] }}</p>
                            </div>


                            @if(!$notification['is_read'])
                                <div class="w-2 h-2 bg-gold-400 rounded-full flex-shrink-0 mt-2"></div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="p-6 text-center">
                    <ion-icon wire:ignore name="notifications-off-outline" class="text-4xl text-gray-600 mb-2"></ion-icon>
                    <p class="text-sm text-gray-400">No tienes notificaciones</p>
                </div>
            @endif
        </div>


        @if(count($notifications) > 0)
            <div class="p-3 border-t border-gray-700 text-center">
                <a href="{{ route('account.index') }}" class="text-xs text-gray-400 hover:text-gold-400 transition-colors">
                    Ver todas las notificaciones
                </a>
            </div>
        @endif
    </div>
</div>
@endauth
</div>
