
<div id="view-prompt" class="max-w-4xl mx-auto space-y-8 hidden animate-fade-in">
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-white">El Prompt</h2>
            <span class="text-xs text-green-400 bg-green-500/10 px-2 py-1 rounded border border-green-500/20">{{ $prompt->aiModel->name ?? 'AI' }}</span>
        </div>
        <div class="bg-dark-code border border-dark-border rounded-xl overflow-hidden mb-6">
            <div class="flex items-center justify-between px-4 py-2 border-b border-dark-border bg-dark-panel">
                 <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                </div>
                <span class="text-xs text-gray-500 font-mono">prompt_template</span>
            </div>
            <textarea id="prompt-text" class="w-full h-40 bg-dark-code text-gray-300 font-mono text-sm p-4 focus:outline-none resize-none" spellcheck="false" placeholder="Escribe aquí tu prompt...">{{ $prompt->prompt_text ?? '' }}</textarea>
        </div>
        <h3 class="font-bold text-white mb-3">Descripción y guia de uso</h3>
        <div class="bg-dark-input border border-dark-border rounded-lg overflow-hidden flex flex-col">
            <div class="bg-dark-hover/30 p-2 border-b border-dark-border flex flex-wrap gap-1 text-gray-400 text-sm">
                <button onclick="formatDoc('bold')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded font-bold w-7 h-7 flex items-center justify-center" title="Negrita">B</button>
                <button onclick="formatDoc('italic')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded italic w-7 h-7 flex items-center justify-center" title="Itálica">I</button>
                <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                <button onclick="formatDoc('insertUnorderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Lista"><ion-icon name="list"></ion-icon></button>
                <button onclick="formatDoc('insertOrderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Lista Numerada"><ion-icon name="list-circle"></ion-icon></button>
                <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                <button onclick="addLink()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Insertar Link"><ion-icon name="link"></ion-icon></button>
                <button onclick="formatDoc('undo')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><ion-icon name="arrow-undo"></ion-icon></button>
            </div>
            <div id="instruction-editor" class="rich-editor-content w-full bg-transparent p-4 text-white focus:outline-none overflow-y-auto" contenteditable="true">{!! $prompt->instructions ?? '<p>Para obtener los mejores resultados, asegúrate de usar la versión correcta del modelo.</p>' !!}</div>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-white">Parámetros Recomendados</h2>
            <button onclick="addParameterRow()" class="px-3 py-1.5 text-xs font-bold text-black bg-gold-400 rounded-lg hover:bg-gold-500 transition-colors flex items-center gap-1">
                <ion-icon name="add"></ion-icon> Agregar Parámetro
            </button>
        </div>
        <div class="space-y-4">
            <div class="grid grid-cols-12 gap-4 text-xs font-bold text-gray-500 uppercase px-2">
                <div class="col-span-5 md:col-span-4">Nombre del Parámetro</div>
                <div class="col-span-6 md:col-span-7">Valor Recomendado</div>
                <div class="col-span-1 text-right"></div>
            </div>
            <div id="parameters-container" class="space-y-3">
            </div>
            <p class="text-[10px] text-gray-500 mt-2 px-2 italic">Añade los parámetros necesarios para que el usuario obtenga el resultado exacto (ej: Negative prompt, Aspect Ratio, Seeds, etc).</p>
        </div>
    </div>
</div>
