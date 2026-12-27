
<div id="view-details" class="max-w-4xl mx-auto space-y-8 hidden animate-fade-in">
     <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
         <h2 class="text-xl font-bold text-white mb-4">Descripción Detallada</h2>
          <div class="bg-dark-input border border-dark-border rounded-lg overflow-hidden flex flex-col">
            <div class="bg-dark-hover/30 p-2 border-b border-dark-border flex flex-wrap gap-1 text-gray-400 text-sm">
                <button type="button" onclick="formatDoc('bold')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded font-bold w-7 h-7 flex items-center justify-center" title="Negrita">B</button>
                <button type="button" onclick="formatDoc('italic')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded italic w-7 h-7 flex items-center justify-center" title="Itálica">I</button>
                <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                <button type="button" onclick="formatDoc('insertUnorderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Lista"><ion-icon name="list"></ion-icon></button>
                <button type="button" onclick="formatDoc('insertOrderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Lista Numerada"><ion-icon name="list-circle"></ion-icon></button>
                <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                <button type="button" onclick="formatDoc('formatBlock', 'h2')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded font-bold text-xs" title="Título">H2</button>
                <button type="button" onclick="formatDoc('formatBlock', 'p')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded text-xs" title="Párrafo">P</button>
            </div>
            <div id="description-editor" class="rich-editor-content w-full bg-transparent p-4 text-white focus:outline-none overflow-y-auto min-h-[200px]" contenteditable="true">{!! $service->description ?? '<p>Describe detalladamente tu servicio...</p>' !!}</div>
        </div>
     </div>
     <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-bold text-white">¿Qué incluye el servicio?</h2>
                <p class="text-xs text-gray-500 mt-1">Lista los elementos que el cliente recibirá.</p>
            </div>
            <button type="button" onclick="addIncludeRow()" class="px-3 py-1.5 text-xs font-bold text-black bg-gold-400 rounded-lg hover:bg-gold-500 transition-colors flex items-center gap-1">
                <ion-icon name="add"></ion-icon> Añadir Item
            </button>
        </div>
        <div id="includes-container" class="space-y-3">

        </div>
        <p class="text-[10px] text-gray-600 mt-4 italic">Tip: Añade elementos específicos como "Código fuente", "Soporte por 30 días", etc.</p>
    </div>
</div>
