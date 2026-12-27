{{-- ─── Achievements Grid ────────────────────────────────────────────── --}}
<h2 class="text-lg font-bold text-white mb-6">Logros Configurados</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

    @forelse($this->achievements as $achievement)
    @php $color = $achievement->color; @endphp

    <div wire:key="achievement-{{ $achievement->id }}"
         class="bg-dark-card border border-dark-border rounded-xl flex flex-col overflow-hidden group hover:border-{{ $color }}-400/50 transition-all duration-300">
        <div class="p-6 flex-1 flex flex-col items-center text-center relative">
            <span class="absolute top-4 right-4 bg-{{ $color }}-500/10 text-{{ $color }}-400 text-[10px] font-bold px-2 py-0.5 rounded border border-{{ $color }}-500/20 uppercase tracking-wide">
                {{ ucfirst($achievement->trigger_type) }}
            </span>
            <div class="w-20 h-20 bg-gradient-to-br from-{{ $color }}-500/20 to-{{ $color }}-500/5 rounded-full flex items-center justify-center mb-4 border-2 border-{{ $color }}-500/20 group-hover:scale-110 transition-transform duration-300 shadow-[0_0_20px_rgba(255,255,255,0.1)]">
                <span class="text-3xl">{{ $achievement->icon }}</span>
            </div>
            <h3 class="text-white font-bold text-lg mb-2">{{ $achievement->name }}</h3>
            <p class="text-sm text-gray-400 mb-4">{{ Str::limit($achievement->description, 60) }}</p>
            <div class="mt-auto px-4 py-1.5 bg-dark-bg/50 rounded-lg border border-dark-border text-xs text-gray-400 w-full mb-4">
                <span class="block font-bold text-{{ $color }}-400 mb-0.5">Disparador:</span>
                {{ $achievement->trigger_event ?? $achievement->trigger_type }}
                {{ $achievement->trigger_value ? '> ' . $achievement->trigger_value : '' }}
            </div>
        </div>
        <div class="p-4 bg-dark-bg border-t border-dark-border flex justify-between items-center">
            <span class="text-xs font-bold text-gold-400">+{{ $achievement->xp }} XP</span>
            <div class="flex gap-2">
                <button wire:click="editAchievement({{ $achievement->id }})"
                    class="text-gray-400 hover:text-white transition-colors" title="Editar">
                    <ion-icon wire:ignore name="create-outline" class="text-lg"></ion-icon>
                </button>
                <button wire:click="deleteAchievement({{ $achievement->id }})"
                    wire:confirm="¿Estás seguro de eliminar este logro?"
                    class="text-red-400 hover:text-red-300 transition-colors" title="Eliminar">
                    <ion-icon wire:ignore name="trash-outline" class="text-lg"></ion-icon>
                </button>
            </div>
        </div>
    </div>

    @empty
    <div class="col-span-full text-center py-10">
        <p class="text-gray-500">No hay logros configurados aún.</p>
    </div>
    @endforelse

</div>
