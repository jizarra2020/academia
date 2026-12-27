@php
    function resolveAssetUrl($path) {
        if (empty($path)) return null;
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
            if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
            return $pullZone . '/' . ltrim($path, '/');
        }
        return asset('storage/' . $path);
    }
@endphp

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-bold text-white">Categorías de Cursos</h2>
        <button wire:click="openCategoryModal" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
            <ion-icon wire:ignore name="add-circle-outline" class="text-lg"></ion-icon> Nueva Categoría
        </button>
    </div>
    
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Nombre</th>
                        <th class="p-4 font-medium border-b border-dark-border">Tipo</th>
                        <th class="p-4 font-medium border-b border-dark-border">Cursos</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                    @foreach($categories as $category)
                    <tr class="hover:bg-dark-hover/50 transition-colors {{ $category->parent_id ? 'bg-dark-bg/30' : '' }}">
                        <td class="p-4 {{ $category->parent_id ? 'pl-10' : '' }}">
                            @if($category->parent_id)
                                <div class="flex items-center gap-2">
                                    <ion-icon wire:ignore name="return-down-forward-outline" class="text-gray-500"></ion-icon>
                                    <span class="text-gray-300">{{ $category->name }}</span>
                                </div>
                            @elseif($category->image_path)
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-cover bg-center border border-dark-border" style="background-image: url('{{ resolveAssetUrl($category->image_path) }}');"></div>
                                    <span class="font-bold text-white">{{ $category->name }}</span>
                                </div>
                            @else
                                <span class="font-bold text-white">{{ $category->name }}</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @if($category->parent_id)
                                <span class="text-gray-500 text-xs uppercase">Subcategoría</span>
                            @else
                                <span class="bg-blue-500/10 text-blue-400 px-2 py-1 rounded text-xs font-bold uppercase">Categoría Principal</span>
                            @endif
                        </td>
                        <td class="p-4 text-gray-300">{{ $category->courses_count }}</td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                <button wire:click="editCategory({{ $category->id }})" class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar">
                                    <ion-icon wire:ignore name="create-outline"></ion-icon>
                                </button>
                                @if(auth()->user()->hasRole('super-admin'))
                                <button wire:click="deleteCategory({{ $category->id }})" wire:confirm="¿Eliminar esta categoría?" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                    <ion-icon wire:ignore name="trash-outline"></ion-icon>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
