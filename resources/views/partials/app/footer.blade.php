<footer class="mt-16 border-t border-gray-800 pt-8 pb-4">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-500">
        <p>© 2024 Elitmaster Academy</p>
        <div class="flex gap-6">
            <a href="{{ route('about') }}" class="hover:text-gold-400 transition-colors" wire:navigate>Acerca de</a>
            <a href="{{ route('legal.terms') }}" class="hover:text-gold-400 transition-colors" wire:navigate>Términos</a>
            <a href="{{ route('legal.privacy') }}" class="hover:text-gold-400 transition-colors" wire:navigate>Privacidad</a>
            <a href="{{ route('legal.partners') }}" class="hover:text-gold-400 transition-colors" wire:navigate>Socios</a>
            <a href="{{ route('legal.refund') }}" class="hover:text-gold-400 transition-colors" wire:navigate>Reembolsos</a>
            <a href="https://kb.mique.host/elitmaster-academy" target="_blank" class="hover:text-gold-400 transition-colors">Ayuda</a>
        </div>
    </div>
</footer>
