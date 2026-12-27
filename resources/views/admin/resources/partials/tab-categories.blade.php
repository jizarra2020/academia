<div id="tab-categories" class="space-y-6 hidden animate-fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-bold text-white">Categorías y Subcategorías</h2>
        <button onclick="openModal('modal-category')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
            <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nueva Categoría
        </button>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                    <th class="p-4 font-medium border-b border-dark-border">Nombre</th>
                    <th class="p-4 font-medium border-b border-dark-border">Categoría Padre</th>
                    <th class="p-4 font-medium border-b border-dark-border">Slug</th>
                    <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-dark-border">
                @foreach($categories->whereNull('parent_id') as $category)
                <tr class="hover:bg-dark-hover/50 transition-colors {{ !$category->is_active ? 'opacity-60 grayscale' : '' }}" id="category-row-{{ $category->id }}">
                    <td class="p-4 flex items-center gap-2" id="category-name-cell-{{ $category->id }}">
                        @if(!$category->is_active)
                        <div class="w-2 h-2 bg-red-500 rounded-full category-inactive-badge" title="Inactivo"></div>
                        @endif
                        <span class="font-bold text-white">{{ $category->name }}</span>
                    </td>
                    <td class="p-4 text-gray-500">-</td>
                    <td class="p-4 text-gray-400">{{ $category->slug }}</td>
                    <td class="p-4 text-center flex justify-center items-center gap-2">
                        <button onclick="toggleCategoryStatus({{ $category->id }}, this)" class="{{ $category->is_active ? 'text-green-500 hover:text-green-400' : 'text-gray-500 hover:text-gray-400' }}" title="{{ $category->is_active ? 'Desactivar' : 'Activar' }}">
                            <ion-icon name="{{ $category->is_active ? 'eye-outline' : 'eye-off-outline' }}" class="text-lg"></ion-icon>
                        </button>
                        <button onclick='editCategory(@json($category))' class="text-gray-400 hover:text-gold-400" title="Editar"><ion-icon name="create-outline" class="text-lg"></ion-icon></button>
                        <form action="{{ route('admin.resources.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-400" title="Eliminar"><ion-icon name="trash-outline" class="text-lg"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @foreach($category->children as $child)
                <tr class="hover:bg-dark-hover/50 transition-colors bg-dark-card/50 {{ !$child->is_active ? 'opacity-60 grayscale' : '' }}" id="category-row-{{ $child->id }}">
                    <td class="p-4">
                        <div class="flex items-center gap-2 ml-4" id="category-name-cell-{{ $child->id }}">
                            <ion-icon name="return-down-forward-outline" class="text-gray-500"></ion-icon>
                            @if(!$child->is_active)
                            <div class="w-2 h-2 bg-red-500 rounded-full category-inactive-badge" title="Inactivo"></div>
                            @endif
                            <span class="text-gray-300">{{ $child->name }}</span>
                        </div>
                    </td>
                    <td class="p-4 text-blue-400">
                        {{ $category->name }}
                    </td>
                    <td class="p-4 text-gray-400">{{ $child->slug }}</td>
                    <td class="p-4 text-center flex justify-center items-center gap-2">
                        <button onclick="toggleCategoryStatus({{ $child->id }}, this)" class="{{ $child->is_active ? 'text-green-500 hover:text-green-400' : 'text-gray-500 hover:text-gray-400' }}" title="{{ $child->is_active ? 'Desactivar' : 'Activar' }}">
                            <ion-icon name="{{ $child->is_active ? 'eye-outline' : 'eye-off-outline' }}" class="text-lg"></ion-icon>
                        </button>
                        <button onclick='editCategory(@json($child))' class="text-gray-400 hover:text-gold-400" title="Editar"><ion-icon name="create-outline" class="text-lg"></ion-icon></button>
                        <form action="{{ route('admin.resources.categories.destroy', $child->id) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-400" title="Eliminar"><ion-icon name="trash-outline" class="text-lg"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
