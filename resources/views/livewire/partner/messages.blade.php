<div class="flex-1 flex overflow-hidden relative h-[calc(100vh-theme('spacing.32'))] md:h-[calc(100vh-theme('spacing.24'))] -m-6 lg:-m-8">

    <aside class="w-full md:w-80 lg:w-96 border-r border-dark-border flex flex-col bg-dark-bg absolute md:relative z-20 h-full transform transition-transform duration-300" id="chat-list">
        <div class="p-4 border-b border-dark-border">
            <h2 class="text-xl font-bold text-white mb-4">Mensajes</h2>
            <div class="relative">
                <ion-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input type="text" wire:model.live="search" placeholder="Buscar estudiante..."
                    class="w-full pl-10 pr-4 py-2 bg-dark-card border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors placeholder-gray-600">
            </div>
        </div>

        <div class="flex-1 overflow-y-auto custom-scrollbar">
            @forelse($conversations as $conversation)
                @php
                    $otherUser = $conversation->otherUser(auth()->id());
                    $unreadCount = $conversation->unreadCount(auth()->id());
                    $isActive = $selectedConversation && $selectedConversation->id === $conversation->id;
                @endphp

                <div wire:click="selectConversation({{ $conversation->id }})"
                     class="flex items-center gap-3 p-4 cursor-pointer {{ $isActive ? 'bg-dark-card border-l-4 border-gold-400' : 'border-l-4 border-transparent hover:bg-dark-hover' }} transition-colors">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($otherUser->name) }}&background=random" class="w-12 h-12 rounded-full object-cover">
                        @if($otherUser->is_online ?? false)
                            <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-dark-card"></div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-baseline mb-1">
                            <h4 class="{{ $unreadCount > 0 ? 'text-gray-200 font-bold' : 'text-gray-300 font-medium' }} text-sm truncate">{{ $otherUser->name }}</h4>
                            <span class="text-xs {{ $unreadCount > 0 ? 'text-gold-400 font-bold' : 'text-gray-500' }}">
                                {{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans(null, true, true) : '' }}
                            </span>
                        </div>
                        <p class="text-xs {{ $unreadCount > 0 ? 'text-white font-bold' : 'text-gray-500' }} truncate">
                            {{ $conversation->lastMessage?->message ?? 'Sin mensajes' }}
                        </p>
                    </div>
                    @if($unreadCount > 0)
                        <div class="w-5 h-5 bg-gold-400 text-black text-[10px] font-bold rounded-full flex items-center justify-center">{{ $unreadCount }}</div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-gray-500">
                    <ion-icon name="chatbubbles-outline" class="text-5xl mb-2"></ion-icon>
                    <p>No hay conversaciones</p>
                </div>
            @endforelse
        </div>
    </aside>


    <section class="flex-1 flex flex-col bg-dark-bg/50 relative w-full md:w-auto transform {{ $selectedConversation ? 'translate-x-0' : 'translate-x-full md:translate-x-0' }} transition-transform duration-300 absolute inset-0 md:relative z-30" id="chat-window">
        @if($selectedConversation)
            @php
                $otherUser = $selectedConversation->otherUser(auth()->id());
            @endphp


            <div class="h-16 border-b border-dark-border flex items-center justify-between px-6 bg-dark-card/90 backdrop-blur-sm">
                <div class="flex items-center gap-3">
                    <button class="md:hidden text-gray-400 hover:text-white mr-2" wire:click="$set('selectedConversation', null)">
                        <ion-icon name="arrow-back" class="text-2xl"></ion-icon>
                    </button>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($otherUser->name) }}&background=random" class="w-10 h-10 rounded-full object-cover border border-dark-border">
                    <div>
                        <h3 class="text-white font-bold text-sm">{{ $otherUser->name }}</h3>
                        <p class="text-xs {{ $otherUser->is_online ?? false ? 'text-green-400' : 'text-gray-500' }} flex items-center gap-1">
                            @if($otherUser->is_online ?? false)
                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span> En línea
                            @else
                                Desconectado
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-2 text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg transition-colors" title="Ver Perfil">
                        <ion-icon name="person-circle-outline" class="text-xl"></ion-icon>
                    </button>
                    <button class="p-2 text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg transition-colors" title="Más opciones">
                        <ion-icon name="ellipsis-vertical" class="text-xl"></ion-icon>
                    </button>
                </div>
            </div>


            <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar bg-[url('{{ asset('assets/images/pattern-dark.png') }}')] bg-repeat opacity-95" id="messages-container">
                @php
                    $currentDate = null;
                @endphp

                @foreach($messages as $message)
                    @php
                        $messageDate = $message->created_at->format('Y-m-d');
                        $showDateDivider = $currentDate !== $messageDate;
                        $currentDate = $messageDate;
                        $isSent = $message->sender_id === auth()->id();
                    @endphp

                    @if($showDateDivider)
                        <div class="flex justify-center">
                            <span class="text-[10px] bg-dark-card border border-dark-border px-3 py-1 rounded-full text-gray-500 uppercase font-bold tracking-wider">
                                {{ $message->created_at->isToday() ? 'Hoy' : ($message->created_at->isYesterday() ? 'Ayer' : $message->created_at->format('d M Y')) }}
                            </span>
                        </div>
                    @endif

                    @if($isSent)

                        <div class="flex items-end gap-3 justify-end group">
                            <div class="max-w-[80%] md:max-w-[60%] text-right">
                                <div class="bg-gold-400 text-black p-3.5 rounded-2xl rounded-br-none text-sm font-medium shadow-lg shadow-gold-400/10 leading-relaxed text-left">
                                    {{ $message->message }}
                                </div>
                                <span class="text-[10px] text-gray-500 mr-1 mt-1 block flex justify-end gap-1 items-center">
                                    {{ $message->created_at->format('g:i A') }}
                                    @if($message->is_read)
                                        <ion-icon name="checkmark-done-outline" class="text-gold-400 text-sm"></ion-icon>
                                    @else
                                        <ion-icon name="checkmark-outline" class="text-gray-500 text-sm"></ion-icon>
                                    @endif
                                </span>
                            </div>
                        </div>
                    @else

                        <div class="flex items-end gap-3 group">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($message->sender->name) }}&background=random" class="w-8 h-8 rounded-full object-cover mb-1">
                            <div class="max-w-[80%] md:max-w-[60%]">
                                <div class="bg-dark-card border border-dark-border p-3.5 rounded-2xl rounded-bl-none text-sm text-gray-300 shadow-sm leading-relaxed">
                                    {{ $message->message }}
                                </div>
                                <span class="text-[10px] text-gray-500 ml-1 mt-1 block">{{ $message->created_at->format('g:i A') }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>


            <div class="p-4 bg-dark-card border-t border-dark-border">
                <form wire:submit.prevent="sendMessage" class="flex items-end gap-2">
                    <button type="button" class="p-3 text-gray-400 hover:text-white bg-dark-bg border border-dark-border rounded-xl hover:bg-dark-hover transition-colors">
                        <ion-icon name="add-circle" class="text-xl"></ion-icon>
                    </button>
                    <div class="flex-1 relative">
                        <textarea wire:model="newMessage" id="messageInput" rows="1" placeholder="Escribe un mensaje..."
                            class="w-full bg-dark-bg border border-dark-border rounded-xl py-3 pl-4 pr-12 text-sm text-white focus:outline-none focus:border-gold-400 resize-none max-h-32 custom-scrollbar"></textarea>
                        <button type="button" class="absolute right-3 bottom-2.5 text-gray-400 hover:text-white">
                            <ion-icon name="happy-outline" class="text-xl"></ion-icon>
                        </button>
                    </div>
                    <button type="submit" class="p-3 bg-gold-400 hover:bg-gold-500 text-black rounded-xl transition-transform hover:-translate-y-1 shadow-lg shadow-gold-400/20">
                        <ion-icon name="send" class="text-xl pl-0.5 pt-0.5"></ion-icon>
                    </button>
                </form>
            </div>
        @else

            <div class="flex-1 flex items-center justify-center text-gray-500">
                <div class="text-center">
                    <ion-icon name="chatbubble-ellipses-outline" class="text-6xl mb-4"></ion-icon>
                    <p class="text-lg">Selecciona una conversación para comenzar</p>
                </div>
            </div>
        @endif
    </section>

    @script
    <script>
        // Auto-resize textarea
        document.addEventListener('livewire:navigated', () => {
            const textarea = document.getElementById('messageInput');
            if (textarea) {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
            }
        });

        // Scroll to bottom when message is sent
        $wire.on('message-sent', () => {
            const container = document.getElementById('messages-container');
            if (container) {
                setTimeout(() => {
                    container.scrollTop = container.scrollHeight;
                }, 100);
            }
        });

        // Scroll to bottom when conversation is selected
        Livewire.hook('morph.updated', ({ el, component }) => {
            if (el.id === 'messages-container') {
                setTimeout(() => {
                    el.scrollTop = el.scrollHeight;
                }, 100);
            }
        });
    </script>
    @endscript
</div>
