<div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl transform translate-y-20 opacity-0 transition-all duration-300 flex items-center gap-3 z-50">
    <ion-icon wire:ignore id="toast-icon" name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
    <span id="toast-message" class="font-bold text-sm">Artículo guardado</span>
</div>

<style>
    .rich-editor-content { outline: none; }
    .rich-editor-content ul { list-style-type: disc; margin-left: 1.5rem; }
    .rich-editor-content ol { list-style-type: decimal; margin-left: 1.5rem; }
    .rich-editor-content h2 { font-size: 1.5rem; font-weight: bold; margin: 1rem 0 0.5rem; color: white; }
    .rich-editor-content h3 { font-size: 1.25rem; font-weight: bold; margin: 0.75rem 0 0.5rem; color: white; }
    .rich-editor-content a { color: #ffc800; text-decoration: underline; }
    .rich-editor-content p { margin-bottom: 0.75rem; }
    .rich-editor-content blockquote { border-left: 4px solid #ffc800; padding-left: 1rem; color: #9ca3af; font-style: italic; margin: 1rem 0; }
    .rich-editor-content pre { background: rgba(0, 0, 0, 0.5); padding: 1rem; border-radius: 0.5rem; border: 1px solid #374151; overflow-x: auto; font-family: monospace; color: #e5e7eb; margin: 1rem 0; }
    .rich-editor-content img { max-width: 100%; border-radius: 0.5rem; margin: 1rem 0; }
</style>

<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('show-toast', (event) => {
            const toast = document.getElementById('toast');
            const messageEl = document.getElementById('toast-message');
            const icon = document.getElementById('toast-icon');

            messageEl.innerText = event.message || 'Artículo guardado correctamente';

            toast.classList.remove('border-red-500');
            toast.classList.add('border-gold-400');
            icon.setAttribute('name', 'checkmark-circle');
            icon.classList.remove('text-red-500');
            icon.classList.add('text-gold-400');

            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        });
    });
</script>
