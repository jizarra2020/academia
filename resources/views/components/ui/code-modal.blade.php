{{-- Modal: Insertar Bloque de Código Global --}}
<div x-data="codeModal()"
     x-show="isOpen" 
     x-cloak 
     @open-code-modal.window="isOpen = true"
     class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
    
    <div class="bg-dark-card rounded-xl border border-dark-border w-full max-w-2xl shadow-2xl overflow-hidden" x-transition @click.away="isOpen = false">
        {{-- Header --}}
        <div class="p-5 border-b border-dark-border flex justify-between items-center bg-dark-bg/50">
            <h3 class="font-bold text-white flex items-center gap-2">
                <ion-icon name="code-slash" class="text-[#569cd6]"></ion-icon>
                Insertar Bloque de Código
            </h3>
            <button type="button" @click="isOpen = false" class="text-gray-400 hover:text-white transition-colors">
                <ion-icon name="close-outline" class="text-2xl"></ion-icon>
            </button>
        </div>

        <div class="p-5 space-y-4">
            {{-- Selector de lenguaje --}}
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Lenguaje</label>
                <div class="grid grid-cols-5 gap-2">
                    @foreach([
                        ['php',        'PHP',        '#c586c0'],
                        ['javascript', 'JavaScript', '#f7df1e'],
                        ['html',       'HTML',       '#4ec9b0'],
                        ['css',        'CSS',        '#569cd6'],
                        ['blade',      'Blade',      '#ff2d20'],
                        ['python',     'Python',     '#3572A5'],
                        ['sql',        'SQL',        '#b5cea8'],
                        ['bash',       'Bash',       '#27c93f'],
                        ['json',       'JSON',       '#dcdcaa'],
                        ['text',       'Texto',      '#858585'],
                    ] as [$val, $label, $color])
                    <button type="button"
                        @click="codeLang = '{{ $val }}'"
                        :class="codeLang === '{{ $val }}' ? 'ring-2 ring-white/30 bg-dark-bg' : 'opacity-60 hover:opacity-100'"
                        class="py-2 px-3 rounded-lg text-xs font-bold transition-all border border-dark-border text-white">
                        <span style="color:{{ $color }};">{{ $label }}</span>
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Textarea del código --}}
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Código</label>
                <textarea
                    x-model="codeContent"
                    rows="12"
                    placeholder="Pega o escribe tu código aquí..."
                    spellcheck="false"
                    class="w-full bg-[#1e1e1e] border border-dark-border rounded-lg px-4 py-3 text-[#d4d4d4] focus:outline-none focus:border-[#569cd6] text-sm font-mono leading-relaxed resize-none"
                    style="font-family:'Fira Code','Cascadia Code','JetBrains Mono',Consolas,monospace;tab-size:4;"
                    @keydown.tab.prevent="
                        const ta = $event.target;
                        const s = ta.selectionStart, e = ta.selectionEnd;
                        codeContent = codeContent.substring(0, s) + '    ' + codeContent.substring(e);
                        $nextTick(() => { ta.selectionStart = ta.selectionEnd = s + 4; });
                    "
                ></textarea>
            </div>

            {{-- Acciones --}}
            <div class="flex gap-3 pt-1">
                <button type="button" @click="isOpen = false"
                    class="flex-1 py-2.5 rounded-xl text-sm font-bold text-gray-400 border border-dark-border hover:text-white hover:border-white/20 transition-all">
                    Cancelar
                </button>
                <button type="button" @click="insertCode()"
                    :disabled="!codeContent.trim()"
                    class="flex-1 py-2.5 rounded-xl text-sm font-bold bg-[#569cd6] hover:bg-[#4a8bc4] text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-2 shadow-lg">
                    <ion-icon name="code-slash"></ion-icon>
                    Insertar Código
                </button>
            </div>
        </div>
    </div>
</div>
