<div id="tab-categories" class="space-y-6 hidden animate-fade-in mt-6">
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-bold text-white">Categorías de Servicios</h2>
        <button onclick="openCategoryModal()" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
            <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nueva Categoría
        </button>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                    <th class="p-4 font-medium border-b border-dark-border">Nombre</th>
                    <th class="p-4 font-medium border-b border-dark-border">Tipo</th>
                    <th class="p-4 font-medium border-b border-dark-border">Servicios Activos</th>
                    <th class="p-4 font-medium border-b border-dark-border text-center">Estado</th>
                    <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-dark-border" id="categories-table-body">
                @foreach($categories->whereNull('parent_id') as $category)
                <tr class="hover:bg-dark-hover/50 transition-colors {{ !$category->is_active ? 'opacity-50' : '' }}" id="row-cat-{{ $category->id }}">
                    <td class="p-4">
                        @if($category->image_path)
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-cover bg-center border border-dark-border" style="background-image: url('{{ resolveAssetUrl($category->image_path) }}');"></div>
                                <span class="font-bold text-white">{{ $category->name }}</span>
                            </div>
                        @else
                            <span class="font-bold text-white">{{ $category->name }}</span>
                        @endif
                    </td>
                    <td class="p-4"><span class="bg-blue-500/10 text-blue-400 px-2 py-1 rounded text-xs font-bold uppercase">Categoría Principal</span></td>
                    <td class="p-4 text-gray-300">{{ $category->services_count }}</td>
                    <td class="p-4 text-center">
                        <span id="badge-cat-{{ $category->id }}" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-500/10 text-green-500 border border-green-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20' }}">
                            {{ $category->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="toggleCategoryStatus({{ $category->id }}, this)" class="text-gray-400 hover:text-white" title="{{ $category->is_active ? 'Desactivar' : 'Activar' }}">
                                <ion-icon name="{{ $category->is_active ? 'eye-outline' : 'eye-off-outline' }}" class="text-lg"></ion-icon>
                            </button>
                            <button onclick='editCategory(@json($category))' class="text-gray-400 hover:text-gold-400"><ion-icon name="create-outline" class="text-lg"></ion-icon></button>
                            <form action="{{ route('admin.services.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?');" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-gray-400 hover:text-red-400"><ion-icon name="trash-outline" class="text-lg"></ion-icon></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @foreach($category->children as $child)
                <tr class="hover:bg-dark-hover/50 transition-colors bg-dark-bg/30 {{ !$child->is_active ? 'opacity-50' : '' }}" id="row-cat-{{ $child->id }}">
                    <td class="p-4 pl-10">
                        <div class="flex items-center gap-2">
                            <ion-icon name="return-down-forward-outline" class="text-gray-500"></ion-icon>
                            <span class="text-gray-300">{{ $child->name }}</span>
                        </div>
                    </td>
                    <td class="p-4"><span class="text-gray-500 text-xs uppercase">Subcategoría</span></td>
                    <td class="p-4 text-gray-300">{{ $child->services_count }}</td>
                    <td class="p-4 text-center">
                        <span id="badge-cat-{{ $child->id }}" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $child->is_active ? 'bg-green-500/10 text-green-500 border border-green-500/20' : 'bg-red-500/10 text-red-500 border border-red-500/20' }}">
                            {{ $child->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="toggleCategoryStatus({{ $child->id }}, this)" class="text-gray-400 hover:text-white" title="{{ $child->is_active ? 'Desactivar' : 'Activar' }}">
                                <ion-icon name="{{ $child->is_active ? 'eye-outline' : 'eye-off-outline' }}" class="text-lg"></ion-icon>
                            </button>
                            <button onclick='editCategory(@json($child))' class="text-gray-400 hover:text-gold-400"><ion-icon name="create-outline" class="text-lg"></ion-icon></button>
                            <form action="{{ route('admin.services.categories.destroy', $child->id) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?');" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-gray-400 hover:text-red-400"><ion-icon name="trash-outline" class="text-lg"></ion-icon></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
