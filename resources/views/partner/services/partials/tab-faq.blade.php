
<div id="view-faq" class="max-w-4xl mx-auto space-y-8 hidden animate-fade-in">
     <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
         <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-white">Preguntas Frecuentes</h2>
            <button type="button" onclick="addFaqRow()" class="px-3 py-1.5 text-xs font-bold text-black bg-gold-400 rounded-lg hover:bg-gold-500 transition-colors flex items-center gap-1">
                <ion-icon name="add"></ion-icon> Añadir FAQ
            </button>
        </div>
        <div id="faq-container" class="space-y-4">

        </div>
        @if(!isset($service) || $service->faqs->isEmpty())
        <p class="text-center text-gray-600 text-sm py-8" id="faq-empty-state">
            No tienes preguntas frecuentes. Haz clic en "Añadir FAQ" para crear una.
        </p>
        @endif
     </div>
</div>
