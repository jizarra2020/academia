<div class="bg-dark-card rounded-2xl p-6 sm:p-8 shadow-xl border border-gray-700/50 mt-8">
    <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
        <ion-icon name="chatbubbles-outline" class="text-gold-400"></ion-icon> Comentarios ({{ $this->comments->count() }})
    </h3>
    @if(session()->has('message'))
        <div class="bg-green-500/20 text-green-400 p-3 rounded-lg mb-4 text-sm font-medium">
            {{ session('message') }}
        </div>
    @endif
    <div class="space-y-6 mb-8">
        @forelse($this->comments as $comment)
        <div class="flex gap-4 group" wire:key="comment-{{ $comment->id }}">
            <img src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}" class="w-10 h-10 rounded-full border border-gray-600" onerror="this.src='https://placehold.co/100/1e293b/white?text={{ substr($comment->user->name, 0, 1) }}'">
            <div class="flex-1">
                <div class="bg-dark-bg rounded-xl rounded-tl-none p-4 border border-gray-700/50 group-hover:border-gray-600 transition-colors">
                    <div class="flex justify-between items-center mb-2">
                        <h4 class="font-bold text-white text-sm flex items-center gap-2">
                            {{ $comment->user->name }}
                            @if($post->user_id == $comment->user_id)
                                <span class="px-1.5 py-0.5 bg-gold-400 text-black text-[9px] rounded font-bold uppercase tracking-wider">Autor</span>
                            @endif
                        </h4>
                        <span class="text-gray-500 text-xs">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-300 text-sm">{{ $comment->content }}</p>
                </div>

                @if($comment->replies->isNotEmpty())
                    <div class="mt-3 ml-2 space-y-3">
                        @foreach($comment->replies as $reply)
                            <div class="rounded-xl border border-gray-700/50 bg-dark-bg px-4 py-3" wire:key="reply-{{ $reply->id }}">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-bold text-gold-400">{{ $reply->user->name }}</span>
                                    <span class="text-[11px] text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-gray-300">{{ $reply->content }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-sm text-center py-4">Sé el primero en comentar.</p>
        @endforelse
    </div>
    <div class="border-t border-gray-700 pt-6 flex gap-4">
        @auth
             <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center flex-shrink-0 overflow-hidden">
                <img src="{{ auth()->user()->profile_photo_url }}" class="w-full h-full object-cover">
             </div>
             <div class="flex-1">
                 <form wire:submit="saveComment">
                     <textarea wire:model="newComment" rows="3" class="w-full bg-dark-bg border border-gray-700 rounded-xl p-3 text-white placeholder-gray-500 focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-all resize-none text-sm" placeholder="Escribe un comentario..."></textarea>
                     @error('newComment') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                     <div class="flex justify-end mt-2">
                         <button type="submit" class="px-6 py-2 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-lg text-xs transition-colors shadow-lg shadow-gold-400/20 disabled:opacity-50 disabled:cursor-not-allowed" wire:loading.attr="disabled" wire:target="saveComment">
                             <span wire:loading.remove wire:target="saveComment">Publicar</span>
                             <span wire:loading wire:target="saveComment">Publicando...</span>
                         </button>
                     </div>
                 </form>
             </div>
        @else
            <div class="w-full text-center py-4 bg-dark-bg rounded-xl border border-gray-700">
                <p class="text-gray-400 text-sm">Debes <a href="{{ route('login') }}" class="text-gold-400 hover:underline">iniciar sesión</a> para comentar.</p>
            </div>
        @endauth
    </div>
</div>
