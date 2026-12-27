<div class="flex-1 flex flex-col overflow-hidden bg-dark-bg" 
     x-data="{ imageModalOpen: false, imageSource: 'upload', imageUrl: '', isReplying: null }">
    
    <div class="flex-1 overflow-y-auto p-4 space-y-5">
        
        @forelse($comments as $comment)
            
            <div class="flex gap-3">
                <img src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}" class="w-8 h-8 rounded-full object-cover shrink-0 border border-slate-700">
                <div class="flex-1 min-w-0">
                    <div class="bg-slate-800/80 rounded-xl rounded-tl-none p-3 border border-slate-700/50">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-sm font-bold text-white truncate">{{ $comment->user->name }}</span>
                            <span class="text-[10px] text-slate-400 shrink-0 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm text-slate-300 space-y-2 prose prose-invert prose-sm max-w-none">
                            {!! Str::markdown($comment->content) !!}
                        </div>
                    </div>
                    <div class="flex items-center gap-4 mt-1.5 ml-1">
                        <button wire:click="toggleLike({{ $comment->id }})" class="text-[11px] {{ $comment->isLikedBy(Auth::user()) ? 'text-red-400' : 'text-slate-400 hover:text-red-400' }} flex items-center gap-1 font-semibold transition-colors">
                            <ion-icon wire:ignore wire:key="like-main-{{ $comment->id }}-{{ $comment->isLikedBy(Auth::user()) ? '1' : '0' }}" name="{{ $comment->isLikedBy(Auth::user()) ? 'heart' : 'heart-outline' }}" class="text-sm"></ion-icon> <span>{{ $comment->likes->count() }}</span>
                        </button>
                        <button wire:click="replyTo({{ $comment->id }})" @click="isReplying = {{ $comment->id }}" class="text-[11px] text-slate-400 hover:text-gold-400 flex items-center gap-1 font-semibold transition-colors">
                            <ion-icon wire:ignore name="chatbubble-outline" class="text-sm"></ion-icon> <span>Responder</span>
                        </button>
                    </div>

                    
                    <div x-show="isReplying === {{ $comment->id }}" x-collapse class="mt-3">
                        <div class="p-1" x-data="commentEditor(@entangle('replyContent'), 'reply')">
                            <div class="border border-slate-700 rounded-xl bg-black/40 focus-within:border-gold-400 focus-within:ring-1 focus-within:ring-gold-400 transition-all shadow-inner">
                                <div class="flex flex-wrap gap-0.5 p-1.5 border-b border-slate-700 text-slate-400 bg-slate-800/50 rounded-t-xl">
                                    <button type="button" @click="window.activeCommentEditor = editorId; format('bold')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Negrita"><strong class="font-serif">B</strong></button>
                                    <button type="button" @click="window.activeCommentEditor = editorId; format('italic')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Cursiva"><em class="font-serif">I</em></button>
                                    <button type="button" @click="window.activeCommentEditor = editorId; insertMarkdown('`', '`')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Código en línea"><ion-icon wire:ignore name="code-slash"></ion-icon></button>
                                    <div class="w-px h-4 bg-slate-600 my-auto mx-1"></div>
                                    <button type="button" @click="window.activeCommentEditor = editorId; insertMarkdown('\n```\n', '\n```\n')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Bloque de código"><ion-icon wire:ignore name="terminal-outline"></ion-icon></button>
                                    <button type="button" @click="window.activeCommentEditor = editorId; imageModalOpen = true" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Imagen"><ion-icon wire:ignore name="image-outline"></ion-icon></button>
                                    <button type="button" @click="window.activeCommentEditor = editorId; insertLink()" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Enlace"><ion-icon wire:ignore name="link-outline"></ion-icon></button>
                                </div>
                                <textarea 
                                    x-ref="editor"
                                    x-model="content"
                                    @focus="window.activeCommentEditor = editorId"
                                    class="w-full bg-transparent border-none p-3 min-h-[60px] max-h-[150px] outline-none text-sm text-slate-200 resize-y focus:ring-0" 
                                    placeholder="Escribe tu respuesta..."
                                ></textarea>
                                <div class="p-2 pt-0 flex justify-between items-center">
                                    <button @click="isReplying = null" type="button" class="text-xs text-slate-400 hover:text-white px-2 py-1">Cancelar</button>
                                    <button wire:click="postReply" @click="isReplying = null" wire:loading.attr="disabled" type="button" class="bg-gold-400 hover:bg-gold-500 text-black text-xs font-bold px-4 py-1.5 rounded-lg flex items-center gap-2 transition-colors disabled:opacity-50">
                                        <span wire:loading.remove wire:target="postReply"><ion-icon name="send" class="text-sm"></ion-icon></span>
                                        <span wire:loading wire:target="postReply"><ion-icon name="sync" class="text-sm animate-spin"></ion-icon></span>
                                        Responder
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    @if($comment->replies->count() > 0)
                        <div class="mt-4 space-y-4 border-l border-slate-700 pl-4 ml-2">
                            @foreach($comment->replies as $reply)
                                <div class="flex gap-3">
                                    <img src="{{ $reply->user->profile_photo_url }}" alt="{{ $reply->user->name }}" class="w-6 h-6 rounded-full object-cover shrink-0 border border-slate-600">
                                    <div class="flex-1 min-w-0">
                                        <div class="bg-slate-800/40 rounded-xl rounded-tl-none p-2.5 border border-slate-700/30">
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="text-xs font-bold {{ $reply->user_id === $lesson->course->user_id ? 'text-gold-400' : 'text-slate-300' }} truncate flex items-center gap-1">
                                                    {{ $reply->user->name }}
                                                    @if($reply->user_id === $lesson->course->user_id)
                                                        <ion-icon name="checkmark-circle" class="text-[10px]"></ion-icon>
                                                    @endif
                                                </span>
                                                <span class="text-[10px] text-slate-500 shrink-0 ml-2">{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>
                                            <div class="text-sm text-slate-300 prose prose-invert prose-sm max-w-none">
                                                {!! Str::markdown($reply->content) !!}
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4 mt-1.5 ml-1">
                                            <button wire:click="toggleLike({{ $reply->id }})" class="text-[11px] {{ $reply->isLikedBy(Auth::user()) ? 'text-red-400' : 'text-slate-500 hover:text-red-400' }} flex items-center gap-1 font-semibold transition-colors">
                                                <ion-icon wire:key="like-reply-{{ $reply->id }}-{{ $reply->isLikedBy(Auth::user()) ? '1' : '0' }}" name="{{ $reply->isLikedBy(Auth::user()) ? 'heart' : 'heart-outline' }}" class="text-sm"></ion-icon> <span>{{ $reply->likes->count() }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center text-slate-500 py-10 flex flex-col items-center">
                <ion-icon name="chatbubbles-outline" class="text-4xl mb-3 opacity-50"></ion-icon>
                <p class="text-sm">No hay comentarios aún.<br>¡Sé el primero en preguntar o comentar!</p>
            </div>
        @endforelse

    </div>
    
    
    <div class="p-3 border-t border-dark-border bg-dark-surface shrink-0" 
         x-data="commentEditor(@entangle('content'), 'main')" 
         @comment-posted.window="resetEditor()">
        
        <div class="border border-slate-700 rounded-xl bg-black/40 focus-within:border-gold-400 focus-within:ring-1 focus-within:ring-gold-400 transition-all shadow-inner">
            
            <div class="flex flex-wrap gap-0.5 p-1.5 border-b border-slate-700 text-slate-400 bg-slate-800/50 rounded-t-xl">
                <button type="button" @click="window.activeCommentEditor = editorId; format('bold')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Negrita"><strong class="font-serif">B</strong></button>
                <button type="button" @click="window.activeCommentEditor = editorId; format('italic')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Cursiva"><em class="font-serif">I</em></button>
                <button type="button" @click="window.activeCommentEditor = editorId; insertMarkdown('`', '`')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Código en línea"><ion-icon wire:ignore name="code-slash"></ion-icon></button>
                <div class="w-px h-4 bg-slate-600 my-auto mx-1"></div>
                <button type="button" @click="window.activeCommentEditor = editorId; insertMarkdown('\n```\n', '\n```\n')" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Bloque de código"><ion-icon wire:ignore name="terminal-outline"></ion-icon></button>
                <button type="button" @click="window.activeCommentEditor = editorId; imageModalOpen = true" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Imagen"><ion-icon wire:ignore name="image-outline"></ion-icon></button>
                <button type="button" @click="window.activeCommentEditor = editorId; insertLink()" class="w-7 h-7 flex items-center justify-center hover:bg-slate-700 hover:text-white rounded transition-colors" title="Enlace"><ion-icon wire:ignore name="link-outline"></ion-icon></button>
            </div>
            
            
            <textarea 
                x-ref="editor"
                x-model="content"
                @focus="window.activeCommentEditor = editorId"
                class="w-full bg-transparent border-none p-3 min-h-[60px] max-h-[150px] outline-none text-sm text-slate-200 resize-y focus:ring-0" 
                placeholder="Escribe un comentario, usa código o imágenes..."
            ></textarea>
            
            
            <div class="p-2 pt-0 flex justify-between items-center">
                <span class="text-[10px] text-slate-500 font-medium">Puedes usar Markdown</span>
                <button wire:click="postComment" wire:loading.attr="disabled" type="button" class="bg-gold-400 hover:bg-gold-500 text-black text-xs font-bold px-4 py-1.5 rounded-lg flex items-center gap-2 transition-colors shadow-lg shadow-gold-400/20 disabled:opacity-50">
                    <span wire:loading.remove wire:target="postComment"><ion-icon wire:ignore name="send" class="text-sm"></ion-icon></span>
                    <span wire:loading wire:target="postComment"><ion-icon wire:ignore name="sync" class="text-sm animate-spin"></ion-icon></span>
                    Comentar
                </button>
            </div>
        </div>
    </div>

    
    <div x-show="imageModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @click.self="imageModalOpen = false">
        <div class="bg-slate-800 rounded-xl border border-slate-700 w-full max-w-sm shadow-2xl overflow-hidden" x-transition>
            <div class="p-4 border-b border-slate-700 flex justify-between items-center bg-slate-900/50">
                <h3 class="font-bold text-white text-sm">Insertar Imagen</h3>
                <button @click="imageModalOpen = false" class="text-slate-400 hover:text-white">
                    <ion-icon name="close-outline" class="text-xl"></ion-icon>
                </button>
            </div>
            
            <div class="p-4">
                
                <div class="flex gap-2 mb-4 bg-slate-900/50 p-1 rounded-lg">
                    <button @click="imageSource = 'upload'" :class="imageSource === 'upload' ? 'bg-slate-700 text-white shadow' : 'text-slate-400 hover:text-white'" class="flex-1 py-1.5 text-xs font-semibold rounded-md transition-colors">
                        Subir Archivo
                    </button>
                    <button @click="imageSource = 'url'" :class="imageSource === 'url' ? 'bg-slate-700 text-white shadow' : 'text-slate-400 hover:text-white'" class="flex-1 py-1.5 text-xs font-semibold rounded-md transition-colors">
                        Desde URL
                    </button>
                </div>

                
                <div x-show="imageSource === 'upload'">
                    <div class="border-2 border-dashed border-slate-600 rounded-lg p-6 text-center hover:border-gold-400 transition-colors cursor-pointer relative" x-data="{ isUploading: false }">
                        <input type="file" wire:model="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                        
                        <div wire:loading wire:target="image" class="text-gold-400">
                            <ion-icon name="sync" class="text-3xl animate-spin"></ion-icon>
                            <p class="text-xs mt-2 font-medium">Cargando...</p>
                        </div>
                        
                        <div wire:loading.remove wire:target="image">
                            @if($image)
                                <ion-icon name="checkmark-circle" class="text-3xl text-green-500 mb-2"></ion-icon>
                                <p class="text-xs text-white font-medium">Imagen lista</p>
                            @else
                                <ion-icon name="cloud-upload-outline" class="text-3xl text-slate-400 mb-2"></ion-icon>
                                <p class="text-xs text-slate-300 font-medium">Haz clic para seleccionar</p>
                                <p class="text-[10px] text-slate-500 mt-1">Máx. 2MB (JPG, PNG)</p>
                            @endif
                        </div>
                    </div>
                    
                    @error('image') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror

                    <button wire:click="uploadImage" wire:loading.attr="disabled" type="button" class="w-full mt-4 bg-gold-400 hover:bg-gold-500 text-black text-sm font-bold py-2 rounded-lg transition-colors disabled:opacity-50">
                        Insertar Imagen
                    </button>
                </div>

                
                <div x-show="imageSource === 'url'" x-cloak>
                    <input type="url" x-model="imageUrl" placeholder="https://ejemplo.com/imagen.jpg" class="w-full bg-slate-900 border border-slate-700 rounded-lg text-sm text-white px-3 py-2 focus:border-gold-400 focus:ring-1 focus:ring-gold-400 outline-none">
                    
                    <button @click="$dispatch('insert-image-url', { url: imageUrl }); imageModalOpen = false; imageUrl = '';" type="button" class="w-full mt-4 bg-gold-400 hover:bg-gold-500 text-black text-sm font-bold py-2 rounded-lg transition-colors">
                        Insertar Imagen
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>


@script
<script>
    Alpine.data('commentEditor', (content, editorId) => ({
        content: content,
        editorId: editorId,
        
        init() {
            window.addEventListener('image-uploaded', (e) => {
                if (window.activeCommentEditor !== this.editorId) return;
                this.insertMarkdown('![Imagen](' + e.detail.url + ')', '');
                this.imageModalOpen = false;
            });
            
            window.addEventListener('insert-image-url', (e) => {
                if (window.activeCommentEditor !== this.editorId) return;
                this.insertMarkdown('![Imagen](' + e.detail.url + ')', '');
            });
        },
        
        updateContent() {

        },
        
        resetEditor() {
            this.content = '';
        },

        format(command) {
            if (command === 'bold') {
                this.insertMarkdown('**', '**');
            } else if (command === 'italic') {
                this.insertMarkdown('*', '*');
            }
        },

        insertLink() {
            const url = prompt('Ingresa la URL del enlace:');
            if (url) {
                this.insertMarkdown('[Texto del enlace](', url + ')');
            }
        },

        insertMarkdown(prefix, suffix) {
            const el = this.$refs.editor;
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const selectedText = el.value.substring(start, end);
            
            const before = el.value.substring(0, start);
            const after = el.value.substring(end);
            
            this.content = before + prefix + selectedText + suffix + after;
            
            setTimeout(() => {
                el.focus();
                el.selectionStart = start + prefix.length;
                el.selectionEnd = el.selectionStart + selectedText.length;
            }, 10);
        }
    }));
</script>
@endscript
