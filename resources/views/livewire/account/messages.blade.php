<div>

    @push('styles')
    <style>
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
        .message-pattern {
            background-image: radial-gradient(circle at 25% 25%, rgba(255, 200, 0, 0.02) 0%, transparent 50%);
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out forwards;
        }
    </style>
    @endpush


    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white mb-2">Mensajes</h1>
        <p class="text-gray-400">Comunícate con instructores y socios de la plataforma.</p>
    </div>


    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-2xl flex flex-col md:flex-row" style="height: calc(100vh - 280px); min-height: 500px;">


        <aside class="w-full md:w-80 lg:w-96 border-r border-dark-border flex flex-col bg-dark-bg/50 relative z-20 h-full {{ $activeConversationId ? 'hidden md:flex' : 'flex' }}">
            <div class="p-4 border-b border-dark-border">
                <div class="relative">
                    <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar..."
                        class="w-full pl-10 pr-4 py-2.5 bg-dark-bg border border-dark-border rounded-xl text-sm text-white focus:outline-none focus:border-gold-400 transition-colors placeholder-gray-600">
                </div>
            </div>

            <div class="flex-1 overflow-y-auto hide-scroll">
                @forelse($this->conversations as $conversation)
                    @php
                        $otherUser = $conversation->otherUser(auth()->id());
                        $isActive = $activeConversationId == $conversation->id;
                        $unreadCount = $conversation->unreadCount(auth()->id());
                        $lastMsg = $conversation->lastMessage;
                    @endphp
                    <div wire:click="selectConversation({{ $conversation->id }})"
                         class="flex items-center gap-3 p-4 cursor-pointer transition-colors {{ $isActive ? 'bg-dark-card border-l-4 border-gold-400' : 'hover:bg-dark-hover border-l-4 border-transparent' }}">

                        <div class="relative">
                            <img src="{{ $otherUser->profile_photo_url }}" class="w-12 h-12 rounded-full object-cover">

                            <div class="absolute bottom-0 right-0 w-3 h-3 bg-gray-500 rounded-full border-2 border-dark-card"></div>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-1">
                                <h4 class="{{ $isActive ? 'text-white' : 'text-gray-300' }} font-bold text-sm truncate">{{ $otherUser->name }}</h4>
                                <span class="text-xs {{ $unreadCount > 0 ? 'text-gold-400 font-bold' : 'text-gray-500' }}">
                                    {{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : '' }}
                                </span>
                            </div>
                            <p class="text-xs {{ $unreadCount > 0 ? 'text-white font-bold' : 'text-gray-400' }} truncate">
                                {{ $lastMsg ? $lastMsg->message : 'Iniciar conversación' }}
                            </p>
                        </div>

                        @if($unreadCount > 0)
                            <div class="w-5 h-5 bg-gold-400 text-black text-[10px] font-bold rounded-full flex items-center justify-center animate-bounce-slow">
                                {{ $unreadCount }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 text-sm">
                        No se encontraron conversaciones.
                    </div>
                @endforelse
            </div>
        </aside>


        <section class="flex-1 flex flex-col bg-dark-bg/30 relative w-full message-pattern {{ $activeConversationId ? 'flex' : 'hidden md:flex' }}">
            @if($this->activeConversation)
                @php
                    $activeOtherUser = $this->activeConversation->otherUser(auth()->id());
                @endphp


                <div class="h-16 border-b border-dark-border flex items-center justify-between px-6 bg-dark-card/90 backdrop-blur-sm shadow-md z-10">
                    <div class="flex items-center gap-3">
                        <button wire:click="$set('activeConversationId', null)" class="md:hidden text-gray-400 hover:text-white mr-2">
                            <ion-icon wire:ignore name="arrow-back" class="text-2xl"></ion-icon>
                        </button>
                        <div class="relative">
                            <img src="{{ $activeOtherUser->profile_photo_url }}" class="w-10 h-10 rounded-full object-cover border border-dark-border">
                            <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-gray-500 rounded-full border-2 border-dark-card"></div>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-sm flex items-center gap-2">
                                {{ $activeOtherUser->name }}


                            </h3>
                            <p class="text-xs text-gray-400 flex items-center gap-1">

                                Offline
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="p-2 text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg transition-colors" title="Más opciones">
                            <ion-icon wire:ignore name="ellipsis-vertical" class="text-xl"></ion-icon>
                        </button>
                    </div>
                </div>


                <div class="flex-1 overflow-y-auto p-6 space-y-5 scroll-smooth" id="messages-container"
                     x-data x-init="$el.scrollTop = $el.scrollHeight"
                     wire:poll.5s>

                    @foreach($this->messages as $msg)
                        @if($msg->isSentBy(auth()->id()))

                            <div class="flex items-end gap-3 justify-end group animate-fade-in">
                                <div class="max-w-[85%] md:max-w-[65%] text-right">
                                    <div class="bg-gold-400 text-black p-3.5 rounded-2xl rounded-br-none text-sm font-medium shadow-lg shadow-gold-400/10 leading-relaxed text-left">
                                        {{ $msg->message }}
                                    </div>
                                    <span class="text-[10px] text-gray-500 mr-1 mt-1 block flex justify-end gap-1 items-center">
                                        {{ $msg->created_at->format('H:i') }}
                                        @if($msg->is_read)
                                            <ion-icon wire:ignore name="checkmark-done-outline" class="text-gold-400 text-sm"></ion-icon>
                                        @else
                                            <ion-icon wire:ignore name="checkmark-outline" class="text-gray-400 text-sm"></ion-icon>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @else

                            <div class="flex items-end gap-3 group animate-fade-in">
                                <img src="{{ $msg->sender->profile_photo_url }}" class="w-8 h-8 rounded-full object-cover mb-1">
                                <div class="max-w-[85%] md:max-w-[65%]">
                                    <div class="bg-dark-card border border-dark-border p-3.5 rounded-2xl rounded-bl-none text-sm text-gray-300 shadow-sm leading-relaxed">
                                        {{ $msg->message }}
                                    </div>
                                    <span class="text-[10px] text-gray-500 ml-1 mt-1 block">{{ $msg->created_at->format('H:i') }}</span>
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>


                <div class="p-4 bg-dark-card border-t border-dark-border relative z-20">
                    <form wire:submit.prevent="sendMessage" class="flex items-end gap-2">

                        <button type="button" class="p-3 text-gray-400 hover:text-white bg-dark-bg border border-dark-border rounded-xl hover:bg-dark-hover transition-colors">
                            <ion-icon wire:ignore name="attach" class="text-xl"></ion-icon>
                        </button>

                        <div class="flex-1 relative">
                            <input wire:model="messageText" type="text" placeholder="Escribe un mensaje..."
                                   class="w-full bg-dark-bg border border-dark-border rounded-xl py-3 pl-4 pr-12 text-sm text-white focus:outline-none focus:border-gold-400 transition-all">

                            <button type="button" class="absolute right-3 bottom-2.5 text-gray-400 hover:text-white">
                                <ion-icon wire:ignore name="happy-outline" class="text-xl"></ion-icon>
                            </button>
                        </div>

                        <button type="submit" class="p-3 bg-gold-400 hover:bg-gold-500 text-black rounded-xl transition-transform hover:-translate-y-1 shadow-lg shadow-gold-400/20 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                            <ion-icon wire:ignore name="send" class="text-xl pl-0.5 pt-0.5"></ion-icon>
                        </button>
                    </form>
                </div>

            @else

                <div class="flex-1 flex flex-col items-center justify-center text-center p-8 opacity-50">
                    <div class="w-20 h-20 bg-dark-card rounded-full flex items-center justify-center mb-4 border border-dark-border">
                        <ion-icon wire:ignore name="chatbubbles-outline" class="text-4xl text-gray-400"></ion-icon>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Tus Mensajes</h3>
                    <p class="text-gray-400 max-w-xs">Selecciona una conversación de la lista para comenzar a chatear.</p>
                </div>
            @endif
        </section>
    </div>
</div>
