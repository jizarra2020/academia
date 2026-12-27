<div id="tab-types" class="space-y-6 hidden animate-fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-bold text-white">Tipos de Recurso</h2>
        <button onclick="toggleModal('modal-type')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
            <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nuevo Tipo
        </button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($types as $type)
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 flex flex-col justify-between group hover:border-gold-400/30 transition-all {{ !$type->is_active ? 'opacity-60 grayscale' : '' }}" id="type-card-{{ $type->id }}">
            <div class="flex gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400 text-2xl relative" id="type-icon-container-{{ $type->id }}">
                    <ion-icon name="{{ $type->icon }}"></ion-icon>
                    @if(!$type->is_active)
                    <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border-2 border-dark-card type-inactive-badge" title="Inactivo"></div>
                    @endif
                </div>
                <div>
                    <h3 class="font-bold text-white text-lg">{{ $type->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $type->slug }}</p>
                </div>
            </div>
            <div class="border-t border-dark-border pt-4 mt-auto">
                <div class="flex items-center justify-between text-xs text-gray-400 mb-3">
                    <span>Campos activados:</span>
                    <span class="text-white font-bold">{{ $type->specs_count }} campos</span>
                </div>
                <div class="flex gap-1 items-center">
                    <button onclick="toggleModal('modal-specs', '{{ $type->name }}', {{ $type->id }})" class="flex-1 py-1.5 bg-dark-bg hover:bg-dark-hover border border-dark-border rounded text-[11px] font-medium text-gray-300 transition-colors">
                        <ion-icon name="options-outline" class="mr-1"></ion-icon> Especificaciones
                    </button>
                    
                    <button onclick="toggleTypeStatus({{ $type->id }}, this)" class="p-1.5 {{ $type->is_active ? 'text-green-500 hover:text-green-400' : 'text-gray-500 hover:text-gray-400' }}" title="{{ $type->is_active ? 'Desactivar' : 'Activar' }}">
                        <ion-icon name="{{ $type->is_active ? 'eye-outline' : 'eye-off-outline' }}"></ion-icon>
                    </button>
                    
                    <button onclick='editType(@json($type))' class="p-1.5 text-gray-400 hover:text-gold-400" title="Editar"><ion-icon name="create-outline"></ion-icon></button>
                    
                     <form action="{{ route('admin.resources.types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Se eliminará este tipo si no tiene recursos. ¿Continuar?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500" title="Eliminar"><ion-icon name="trash-outline"></ion-icon></button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
