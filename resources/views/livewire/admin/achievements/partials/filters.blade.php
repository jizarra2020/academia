{{-- ─── Filter Tabs ──────────────────────────────────────────────────── --}}
<div class="flex flex-col sm:flex-row gap-4 justify-between bg-dark-card p-2 rounded-xl border border-dark-border overflow-x-auto mb-8">
    <div class="flex gap-2">
        @php
            $filters = [
                'all'    => 'Todos',
                'role'   => 'Roles y Registro',
                'count'  => 'Contenido',
                'amount' => 'Ventas',
                'time'   => 'Antigüedad',
                'manual' => 'Manual',
            ];
        @endphp
        @foreach($filters as $value => $label)
        <button wire:click="filterByType('{{ $value }}')"
            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                {{ $typeFilter === $value
                    ? 'bg-gold-400 text-black font-bold shadow-sm'
                    : 'text-gray-400 hover:text-white hover:bg-dark-hover' }}">
            {{ $label }}
        </button>
        @endforeach
    </div>
</div>
