@extends('layouts.admin')

@php
    // Helper function to resolve asset URLs (Local vs Bunny)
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

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Gestión de Blogs</h1>
            <p class="text-sm text-gray-500">Modera artículos y gestiona categorías del blog</p>
        </div>
    </div>
    <div class="border-b border-dark-border">
        <nav class="flex gap-6" id="tabs-nav">
            <button onclick="switchTab('articles')" id="tab-btn-articles" class="tab-active py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 border-b-2 border-gold-400 text-gold-400">
                <ion-icon name="newspaper-outline" class="text-lg"></ion-icon> Listado de Artículós
            </button>
            <button onclick="switchTab('categories')" id="tab-btn-categories" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 border-b-2 border-transparent text-gray-500 hover:text-white">
                <ion-icon name="grid-outline" class="text-lg"></ion-icon> Categorías
            </button>
        </nav>
    </div>

    
    <div id="tab-articles" class="space-y-6 animate-fade-in mt-6">
        <div id="alert-container"></div>

        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-96">
                <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input type="text" placeholder="Buscar artículo o autor..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
            </div>
            <div class="flex gap-3 w-full md:w-auto">
                <select class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                    <option value="">Todas las Categorías</option>
                    @foreach($categories as $cat)
                        @if(!$cat->parent_id)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endif
                    @endforeach
                </select>
                <select class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                    <option value="">Estado</option>
                    <option value="published">Publicado</option>
                    <option value="pending">Pendiente</option>
                    <option value="draft">Borrador</option>
                    <option value="rejected">Rechazado</option>
                </select>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                            <th class="p-4 font-medium border-b border-dark-border">Artículo</th>
                            <th class="p-4 font-medium border-b border-dark-border">Autor</th>
                            <th class="p-4 font-medium border-b border-dark-border">Categoría</th>
                            <th class="p-4 font-medium border-b border-dark-border">Vistas</th>
                            <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                            <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-dark-border" id="posts-table-body">
                        @forelse($posts as $post)
                        <tr id="post-row-{{ $post->id }}" class="hover:bg-dark-hover/50 transition-colors group">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-cover bg-center" style="background-image: url('{{ $post->image_path ? resolveAssetUrl($post->image_path) : 'https://placehold.co/200x200/1e293b/white?text=No+Image' }}');"></div>
                                    <div>
                                        <p class="text-white font-medium group-hover:text-gold-400 transition-colors">{{ $post->title }}</p>
                                        <p class="text-xs text-gray-500">ID: #B-{{ $post->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-[10px] font-bold">{{ $post->user->initials() }}</div>
                                    <span class="text-gray-300">{{ $post->user->name }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="text-gray-300">{{ $post->category->name }}</span>
                            </td>
                            <td class="p-4 text-gray-400">{{ number_format($post->views) }}</td>
                            <td class="p-4">
                                @if($post->status === 'published')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Publicado</span>
                                @elseif($post->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Pendiente</span>
                                @elseif($post->status === 'draft')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-500/10 text-gray-500 border border-gray-500/20">Borrador</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">Rechazado</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex justify-center gap-2">
                                    <button class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Ver Artículo">
                                        <ion-icon name="eye-outline"></ion-icon>
                                    </button>

                                    @if($post->status !== 'published')
                                    <button onclick="updateBlogStatus({{ $post->id }}, 'published')" class="p-2 bg-dark-bg hover:bg-green-500/20 text-gray-400 hover:text-green-500 rounded-lg transition-colors" title="Publicar">
                                        <ion-icon name="checkmark-circle-outline"></ion-icon>
                                    </button>
                                    @endif

                                    @if($post->status !== 'rejected')
                                    <button onclick="updateBlogStatus({{ $post->id }}, 'rejected')" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Rechazar">
                                        <ion-icon name="close-circle-outline"></ion-icon>
                                    </button>
                                    @endif

                                    <button onclick="deleteBlogPost({{ $post->id }})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                        <ion-icon name="trash-outline"></ion-icon>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">No hay artículos registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div id="tab-categories" class="space-y-6 hidden animate-fade-in mt-6">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-white">Categorías de Blog</h2>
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
                        <th class="p-4 font-medium border-b border-dark-border">Artículos</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border" id="categories-table-body">
                    @foreach($categories as $category)
                    <tr id="category-row-{{ $category->id }}" class="hover:bg-dark-hover/50 transition-colors {{ $category->parent_id ? 'bg-dark-bg/30' : '' }}">
                        <td class="p-4 {{ $category->parent_id ? 'pl-10' : '' }}">
                            @if($category->parent_id)
                                <div class="flex items-center gap-2">
                                    <ion-icon name="return-down-forward-outline" class="text-gray-500"></ion-icon>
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
                        <td class="p-4 text-gray-300">{{ $category->posts_count }}</td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                <button onclick='editCategory(@json($category))' class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar">
                                    <ion-icon name="create-outline"></ion-icon>
                                </button>
                                <button onclick="deleteCategory({{ $category->id }})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div id="modal-category" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-category')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <h3 id="modal-category-title" class="text-xl font-bold text-white mb-4">Nueva Categoría de Blog</h3>
            <form onsubmit="saveCategoryForm(event)" class="space-y-4">
                <input type="hidden" id="cat-id" value="">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                    <input type="text" id="cat-name" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: Tutoriales">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Categoría Padre (Opcional)</label>
                    <select id="cat-parent" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 cursor-pointer">
                        <option value="">Ninguna (Categoría Principal)</option>
                        @foreach($categories as $cat)
                            @if(!$cat->parent_id)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    <p class="text-[10px] text-gray-500 mt-1">Selecciona una padre para crear una subcategoría.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Imagen (Opcional)</label>
                    <input type="file" id="cat-image" accept=".jpg,.jpeg,.png,.webp,.svg,.gif,.avif" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-gray-300 focus:outline-none focus:border-gold-400 text-xs file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-400 file:text-black hover:file:bg-gold-500">
                    <p class="text-[10px] text-gray-500 mt-1">Formatos según configuración (Máx. {{ round((\App\Models\Setting::get('max_image_size') ?? 10240) / 1024) }}MB)</p>
                </div>
                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="toggleModal('modal-category')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showAlert(message, type = 'success') {
            const container = document.getElementById('alert-container');
            const alertClass = type === 'success' ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400';
            const icon = type === 'success' ? 'checkmark-circle' : 'alert-circle';

            container.innerHTML = `
                <div class="${alertClass} border p-4 rounded-lg flex items-center gap-2 animate-fade-in mb-6">
                    <ion-icon name="${icon}" class="text-xl"></ion-icon>
                    ${message}
                </div>
            `;
            setTimeout(() => {
                container.innerHTML = '';
            }, 3000);
        }

        function switchTab(tabName) {
            ['articles', 'categories'].forEach(t => {
                document.getElementById(`tab-${t}`).classList.add('hidden');
                const btn = document.getElementById(`tab-btn-${t}`);
                btn.classList.remove('border-gold-400', 'text-gold-400');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            document.getElementById(`tab-${tabName}`).classList.remove('hidden');
            const activeBtn = document.getElementById(`tab-btn-${tabName}`);
            activeBtn.classList.remove('border-transparent', 'text-gray-500');
            activeBtn.classList.add('border-gold-400', 'text-gold-400');
        }

        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }

        // Helper to resolve asset URL (Bunny or Local)
        function resolveAssetUrl(path) {
            if (!path) return null;
            const bunnyActive = {{ \App\Models\Setting::get('bunny_active', 0) ? 'true' : 'false' }};
            if (bunnyActive) {
                const pullZone = '{{ rtrim(\App\Models\Setting::get("bunny_pull_zone", ""), "/") }}';
                return pullZone + '/' + path.replace(/^\//, '');
            }
            return '/storage/' + path.replace(/^\//, '');
        }

        // --- BLOG POST FUNCTIONS ---

        function updateBlogStatus(id, status) {
            if(status === 'rejected' && !confirm('¿Rechazar artículo?')) return;

            fetch(`/admin/blog/posts/${id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    showAlert(data.message);
                    location.reload(); // Status change affects badges, simpler to reload
                }
            });
        }

        function deleteBlogPost(id) {
            if(!confirm('¿Eliminar artículo permanentemente?')) return;
            fetch(`/admin/blog/posts/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    document.getElementById(`post-row-${id}`).remove();
                    showAlert(data.message);
                }
            });
        }

        // --- CATEGORY FUNCTIONS ---

        function openCategoryModal() {
            document.getElementById('modal-category-title').textContent = 'Nueva Categoría de Blog';
            document.getElementById('cat-id').value = '';
            document.getElementById('cat-name').value = '';
            document.getElementById('cat-parent').value = '';
            document.getElementById('cat-image').value = '';
            toggleModal('modal-category');
        }

        function editCategory(category) {
            document.getElementById('modal-category-title').textContent = 'Editar Categoría';
            document.getElementById('cat-id').value = category.id;
            document.getElementById('cat-name').value = category.name;
            document.getElementById('cat-parent').value = category.parent_id || '';
            document.getElementById('cat-image').value = '';
            toggleModal('modal-category');
        }

        function saveCategoryForm(event) {
            event.preventDefault();

            const categoryId = document.getElementById('cat-id').value;
            const isEdit = categoryId !== '';

            const formData = new FormData();
            formData.append('name', document.getElementById('cat-name').value);
            const parentId = document.getElementById('cat-parent').value;
            if(parentId) formData.append('parent_id', parentId);

            const imageFile = document.getElementById('cat-image').files[0];
            if(imageFile) formData.append('image', imageFile);

            if(isEdit) {
                formData.append('_method', 'PUT');
            }

            const url = isEdit
                ? `/admin/blog/categories/${categoryId}`
                : '{{ route("admin.blog.categories.store") }}';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    toggleModal('modal-category');
                    showAlert(data.message);

                    if(isEdit) {
                        updateCategoryRow(data.category);
                    } else {
                        insertCategoryRow(data.category);
                    }
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error al guardar la categoría', 'error');
            });
        }

        function insertCategoryRow(category) {
            const tbody = document.getElementById('categories-table-body');
            const isSubcategory = category.parent_id !== null;

            let imageHtml = '';
            if (!isSubcategory && category.image_path) {
                const imageUrl = resolveAssetUrl(category.image_path);
                imageHtml = `
                    <div class="w-8 h-8 rounded bg-cover bg-center border border-dark-border"
                         style="background-image: url('${imageUrl}');"></div>
                `;
            }

            const nameContent = isSubcategory
                ? `<div class="flex items-center gap-2">
                       <ion-icon name="return-down-forward-outline" class="text-gray-500"></ion-icon>
                       <span class="text-gray-300">${category.name}</span>
                   </div>`
                : (category.image_path
                    ? `<div class="flex items-center gap-3">
                           ${imageHtml}
                           <span class="font-bold text-white">${category.name}</span>
                       </div>`
                    : `<span class="font-bold text-white">${category.name}</span>`);

            const typeContent = isSubcategory
                ? `<span class="text-gray-500 text-xs uppercase">Subcategoría</span>`
                : `<span class="bg-blue-500/10 text-blue-400 px-2 py-1 rounded text-xs font-bold uppercase">Categoría Principal</span>`;

            const row = document.createElement('tr');
            row.id = `category-row-${category.id}`;
            row.className = `hover:bg-dark-hover/50 transition-colors ${isSubcategory ? 'bg-dark-bg/30' : ''}`;
            row.innerHTML = `
                <td class="p-4 ${isSubcategory ? 'pl-10' : ''}">
                    ${nameContent}
                </td>
                <td class="p-4">
                    ${typeContent}
                </td>
                <td class="p-4 text-gray-300">${category.posts_count || 0}</td>
                <td class="p-4">
                    <div class="flex justify-center gap-2">
                        <button onclick='editCategory(${JSON.stringify(category)})' class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar">
                            <ion-icon name="create-outline"></ion-icon>
                        </button>
                        <button onclick="deleteCategory(${category.id})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                            <ion-icon name="trash-outline"></ion-icon>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        }

        function updateCategoryRow(category) {
            const row = document.getElementById(`category-row-${category.id}`);
            if (!row) return;

            const isSubcategory = category.parent_id !== null;

            let imageHtml = '';
            if (!isSubcategory && category.image_path) {
                const imageUrl = resolveAssetUrl(category.image_path);
                imageHtml = `
                    <div class="w-8 h-8 rounded bg-cover bg-center border border-dark-border"
                         style="background-image: url('${imageUrl}');"></div>
                `;
            }

            const nameContent = isSubcategory
                ? `<div class="flex items-center gap-2">
                       <ion-icon name="return-down-forward-outline" class="text-gray-500"></ion-icon>
                       <span class="text-gray-300">${category.name}</span>
                   </div>`
                : (category.image_path
                    ? `<div class="flex items-center gap-3">
                           ${imageHtml}
                           <span class="font-bold text-white">${category.name}</span>
                       </div>`
                    : `<span class="font-bold text-white">${category.name}</span>`);

            const typeContent = isSubcategory
                ? `<span class="text-gray-500 text-xs uppercase">Subcategoría</span>`
                : `<span class="bg-blue-500/10 text-blue-400 px-2 py-1 rounded text-xs font-bold uppercase">Categoría Principal</span>`;

            row.className = `hover:bg-dark-hover/50 transition-colors ${isSubcategory ? 'bg-dark-bg/30' : ''}`;
            row.innerHTML = `
                <td class="p-4 ${isSubcategory ? 'pl-10' : ''}">
                    ${nameContent}
                </td>
                <td class="p-4">
                    ${typeContent}
                </td>
                <td class="p-4 text-gray-300">${category.posts_count || 0}</td>
                <td class="p-4">
                    <div class="flex justify-center gap-2">
                        <button onclick='editCategory(${JSON.stringify(category)})' class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar">
                            <ion-icon name="create-outline"></ion-icon>
                        </button>
                        <button onclick="deleteCategory(${category.id})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                            <ion-icon name="trash-outline"></ion-icon>
                        </button>
                    </div>
                </td>
            `;
        }

        function deleteCategory(id) {
            if(!confirm('¿Eliminar categoría?')) return;
            fetch(`/admin/blog/categories/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    document.getElementById(`category-row-${id}`).remove();
                    showAlert(data.message);
                }
            });
        }
    </script>
@endsection
