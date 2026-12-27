@extends('layouts.admin')
@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Gestión de Prompts</h1>
            <p class="text-sm text-gray-500">Administra publicaciones, modelos de IA y categorías</p>
        </div>
    </div>
    <div class="border-b border-dark-border">
        <nav class="flex gap-6" id="tabs-nav">
            <button onclick="switchTab('prompts')" id="tab-btn-prompts" class="tab-active py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 border-b-2 border-gold-400 text-gold-400">
                <ion-icon name="list-outline" class="text-lg"></ion-icon> Listado de Prompts
            </button>
            <button onclick="switchTab('models')" id="tab-btn-models" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 border-b-2 border-transparent text-gray-500 hover:text-white">
                <ion-icon name="cube-outline" class="text-lg"></ion-icon> Modelos de IA
            </button>
            <button onclick="switchTab('categories')" id="tab-btn-categories" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 border-b-2 border-transparent text-gray-500 hover:text-white">
                <ion-icon name="pricetags-outline" class="text-lg"></ion-icon> Categorías / Usos
            </button>
        </nav>
    </div>
    <div id="tab-prompts" class="space-y-6 animate-fade-in mt-6">
        <div id="alert-container"></div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-96">
                <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input type="text" id="search-prompt" placeholder="Buscar prompt..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
            </div>
            <div class="flex gap-3 w-full md:w-auto">
                <select id="filter-model" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                    <option value="">Todos los Modelos</option>
                    @foreach($models as $model)
                        <option value="{{ $model->id }}">{{ $model->name }}</option>
                    @endforeach
                </select>
                <select id="filter-status" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                    <option value="">Estado</option>
                    <option value="active">Activo</option>
                    <option value="pending">Pendiente</option>
                    <option value="suspended">Suspendido</option>
                </select>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="prompts-table">
                    <thead>
                        <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                            <th class="p-4 font-medium border-b border-dark-border">Prompt</th>
                            <th class="p-4 font-medium border-b border-dark-border">Autor</th>
                            <th class="p-4 font-medium border-b border-dark-border">Modelo</th>
                            <th class="p-4 font-medium border-b border-dark-border">Precio</th>
                            <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                            <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-dark-border">
                        @forelse($prompts as $prompt)
                        <tr id="prompt-row-{{ $prompt->id }}" class="hover:bg-dark-hover/50 transition-colors group"
                            data-title="{{ strtolower($prompt->title) }}"
                            data-model="{{ $prompt->ai_model_id }}"
                            data-status="{{ $prompt->status }}">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-cover bg-center bg-dark-bg border border-dark-border"
                                         style="background-image: url('{{ $prompt->image_url ?? 'https://ui-avatars.com/api/?name='.urlencode($prompt->title).'&background=1e293b&color=ffc800' }}');"></div>
                                    <div>
                                        <p class="text-white font-medium group-hover:text-gold-400 transition-colors">{{ $prompt->title }}</p>
                                        <p class="text-xs text-gray-500">ID: #P-{{ $prompt->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-[10px] font-bold">{{ $prompt->user->initials() }}</div>
                                    <span class="text-gray-300">{{ $prompt->user->name }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-xs font-medium bg-purple-500/10 text-purple-400 border border-purple-500/20">
                                    <ion-icon name="images-outline"></ion-icon> {{ $prompt->model->name ?? 'Sin modelo' }}
                                </span>
                            </td>
                            <td class="p-4 font-bold text-white">${{ number_format($prompt->price, 2) }}</td>
                            <td class="p-4" id="prompt-status-{{ $prompt->id }}">
                                @if($prompt->status === 'active')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Activo</span>
                                @elseif($prompt->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Pendiente</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">Suspendido</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex justify-center gap-1">

                                    <a href="{{ route('prompts.show', $prompt->slug) }}" target="_blank" class="p-2 bg-dark-bg hover:bg-blue-500/20 text-gray-400 hover:text-blue-400 rounded-lg transition-colors" title="Ver Prompt">
                                        <ion-icon name="eye-outline"></ion-icon>
                                    </a>

                                    <button onclick="openEditModal({{ $prompt->id }})" class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar">
                                        <ion-icon name="create-outline"></ion-icon>
                                    </button>
                                    @if($prompt->status === 'pending')

                                        <button onclick="openApproveModal({{ $prompt->id }}, '{{ addslashes($prompt->title) }}')" class="p-2 bg-dark-bg hover:bg-green-500/20 text-gray-400 hover:text-green-500 rounded-lg transition-colors" title="Publicar">
                                            <ion-icon name="checkmark-circle-outline"></ion-icon>
                                        </button>

                                        <button onclick="openRejectModal({{ $prompt->id }}, '{{ addslashes($prompt->title) }}')" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Rechazar">
                                            <ion-icon name="close-circle-outline"></ion-icon>
                                        </button>
                                    @elseif($prompt->status === 'active')

                                        <button onclick="openRejectModal({{ $prompt->id }}, '{{ addslashes($prompt->title) }}')" class="p-2 bg-dark-bg hover:bg-orange-500/20 text-gray-400 hover:text-orange-500 rounded-lg transition-colors" title="Suspender">
                                            <ion-icon name="ban-outline"></ion-icon>
                                        </button>
                                    @else

                                        <button onclick="openApproveModal({{ $prompt->id }}, '{{ addslashes($prompt->title) }}')" class="p-2 bg-dark-bg hover:bg-green-500/20 text-gray-400 hover:text-green-500 rounded-lg transition-colors" title="Activar">
                                            <ion-icon name="checkmark-circle-outline"></ion-icon>
                                        </button>
                                    @endif

                                    <button onclick="deletePrompt({{ $prompt->id }})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                        <ion-icon name="trash-outline"></ion-icon>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr id="no-prompts">
                            <td colspan="6" class="p-8 text-center text-gray-500">No hay prompts registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div id="tab-models" class="space-y-6 hidden animate-fade-in mt-6">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-white">Modelos de Inteligencia Artificial</h2>
            <button onclick="toggleModal('modal-model')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
                <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nuevo Modelo
            </button>
        </div>
        <div id="models-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($models as $model)
            <div id="model-card-{{ $model->id }}" class="bg-dark-card border border-dark-border rounded-xl p-5 flex items-start justify-between group hover:border-gold-400/30 transition-all" data-name="{{ $model->name }}" data-type="{{ $model->type }}" data-developer="{{ $model->developer ?? '' }}">
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-lg bg-green-500/10 flex items-center justify-center text-green-400 text-2xl">
                        <ion-icon name="planet-outline"></ion-icon>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-lg" id="model-name-{{ $model->id }}">{{ $model->name }}</h3>
                        <div class="flex flex-wrap gap-1 mt-1" id="model-types-{{ $model->id }}">
                            @php
                                $types = is_array($model->type) ? $model->type : (str_contains($model->type, ',') ? explode(',', $model->type) : [$model->type]);
                            @endphp
                            @foreach($types as $type)
                            <span class="text-xs text-gray-500 bg-dark-bg px-2 py-1 rounded">{{ ucfirst(trim($type)) }}</span>
                            @endforeach
                        </div>
                        <p class="text-sm text-gray-400 mt-2" id="model-developer-{{ $model->id }}">{{ $model->developer ?? 'Desconocido' }}</p>
                    </div>
                </div>
                <div class="flex gap-1">
                    <button onclick="openEditModelModal({{ $model->id }})" class="p-2 text-gray-400 hover:text-gold-400 transition-colors" title="Editar">
                        <ion-icon name="create-outline"></ion-icon>
                    </button>
                    <button onclick="deleteModel({{ $model->id }})" class="p-2 text-gray-400 hover:text-red-400 transition-colors" title="Eliminar">
                        <ion-icon name="trash-outline"></ion-icon>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div id="tab-categories" class="space-y-6 hidden animate-fade-in mt-6">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-white">Categorías y Tipos de Uso</h2>
            <button onclick="toggleModal('modal-category')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
                <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nueva Categoría
            </button>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Nombre</th>
                        <th class="p-4 font-medium border-b border-dark-border">Slug</th>
                        <th class="p-4 font-medium border-b border-dark-border">Prompts Asociados</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                    <tbody id="categories-table-body" class="text-sm divide-y divide-dark-border">
                        @foreach($categories as $category)
                        <tr id="category-row-{{ $category->id }}" class="hover:bg-dark-hover/50 transition-colors" data-name="{{ $category->name }}" data-slug="{{ $category->slug }}">
                            <td class="p-4"><span class="font-bold text-white" id="category-name-{{ $category->id }}">{{ $category->name }}</span></td>
                            <td class="p-4 text-gray-400" id="category-slug-{{ $category->id }}">{{ $category->slug }}</td>
                            <td class="p-4"><span class="bg-dark-bg px-2 py-1 rounded text-xs text-gray-300">{{ $category->prompts_count }} prompts</span></td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-1">
                                    <button onclick="openEditCategoryModal({{ $category->id }})" class="p-2 text-gray-400 hover:text-gold-400 transition-colors" title="Editar">
                                        <ion-icon name="create-outline" class="text-lg"></ion-icon>
                                    </button>
                                    <button onclick="deleteCategory({{ $category->id }})" class="p-2 text-gray-400 hover:text-red-400 transition-colors" title="Eliminar">
                                        <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
            </table>
        </div>
    </div>
    <div id="modal-model" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-model')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <h3 class="text-xl font-bold text-white mb-4" id="modal-model-title">Agregar Nuevo Modelo IA</h3>
            <form onsubmit="saveModel(event)" class="space-y-4">
                <input type="hidden" id="model-edit-id" value="">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre del Modelo</label>
                    <input type="text" id="model-name" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: Gemini, GPT-4, Stable Diffusion">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tipos de Salida <span class="text-gray-500 font-normal">(selecciona todos los que apliquen)</span></label>
                    <div class="grid grid-cols-2 gap-2 bg-dark-bg border border-dark-border rounded-lg p-3">
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-dark-hover/50 p-2 rounded-lg transition-colors">
                            <input type="checkbox" name="model-type" value="text" class="w-4 h-4 accent-gold-400 rounded">
                            <ion-icon name="document-text-outline" class="text-blue-400"></ion-icon>
                            <span class="text-sm text-gray-300">Texto</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-dark-hover/50 p-2 rounded-lg transition-colors">
                            <input type="checkbox" name="model-type" value="image" class="w-4 h-4 accent-gold-400 rounded">
                            <ion-icon name="image-outline" class="text-green-400"></ion-icon>
                            <span class="text-sm text-gray-300">Imagen</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-dark-hover/50 p-2 rounded-lg transition-colors">
                            <input type="checkbox" name="model-type" value="audio" class="w-4 h-4 accent-gold-400 rounded">
                            <ion-icon name="musical-notes-outline" class="text-purple-400"></ion-icon>
                            <span class="text-sm text-gray-300">Audio</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-dark-hover/50 p-2 rounded-lg transition-colors">
                            <input type="checkbox" name="model-type" value="video" class="w-4 h-4 accent-gold-400 rounded">
                            <ion-icon name="videocam-outline" class="text-red-400"></ion-icon>
                            <span class="text-sm text-gray-300">Video</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-dark-hover/50 p-2 rounded-lg transition-colors">
                            <input type="checkbox" name="model-type" value="code" class="w-4 h-4 accent-gold-400 rounded">
                            <ion-icon name="code-slash-outline" class="text-yellow-400"></ion-icon>
                            <span class="text-sm text-gray-300">Código</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-dark-hover/50 p-2 rounded-lg transition-colors">
                            <input type="checkbox" name="model-type" value="3d" class="w-4 h-4 accent-gold-400 rounded">
                            <ion-icon name="cube-outline" class="text-cyan-400"></ion-icon>
                            <span class="text-sm text-gray-300">3D</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Selecciona al menos un tipo de salida</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Empresa / Desarrollador</label>
                    <input type="text" id="model-developer" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: Google, OpenAI, Stability AI">
                </div>
                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="closeModelModal()" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-edit-category" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-edit-category')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <h3 class="text-xl font-bold text-white mb-4">Editar Categoría</h3>
            <form onsubmit="updateCategory(event)" class="space-y-4">
                <input type="hidden" id="edit-category-id">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                    <input type="text" id="edit-category-name" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: SEO">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Slug (URL)</label>
                    <input type="text" id="edit-category-slug" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: seo-optimization">
                </div>
                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="toggleModal('modal-edit-category')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
    <div id="modal-category" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-category')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <h3 class="text-xl font-bold text-white mb-4">Nueva Categoría</h3>
            <form onsubmit="addCategory(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                    <input type="text" id="category-name" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: SEO">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Slug (URL)</label>
                    <input type="text" id="category-slug" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: seo-optimization">
                </div>
                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="toggleModal('modal-category')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
                </div>
            </form>
        </div>
    </div>
    <div id="modal-edit" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-edit')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl bg-dark-card border border-dark-border rounded-xl shadow-2xl animate-fade-in-up max-h-[90vh] overflow-hidden flex flex-col">
            <div class="flex justify-between items-center p-6 border-b border-dark-border">
                <div>
                    <h3 class="text-xl font-bold text-white">Editar Prompt</h3>
                    <p class="text-xs text-gray-500">Modifica los datos y decide si notificar al usuario</p>
                </div>
                <button onclick="toggleModal('modal-edit')" class="text-gray-400 hover:text-white">
                    <ion-icon name="close" class="text-2xl"></ion-icon>
                </button>
            </div>
            <div class="p-6 overflow-y-auto flex-1">
                <form id="edit-form" class="space-y-4">
                    <input type="hidden" id="edit-id">
                    <div class="flex gap-4">
                        <div id="edit-image-preview" class="w-20 h-20 rounded-lg bg-cover bg-center bg-dark-bg border border-dark-border flex-shrink-0"></div>
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Título</label>
                            <input type="text" id="edit-title" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Descripción <span class="text-gray-500 font-normal">(solo lectura)</span></label>
                        <div id="edit-description" class="w-full bg-dark-bg/50 border border-dark-border rounded-lg px-4 py-2 text-gray-300 min-h-[4.5rem] max-h-32 overflow-y-auto prose prose-sm prose-invert"></div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Texto del Prompt <span class="text-gray-500 font-normal">(solo lectura)</span></label>
                        <div id="edit-prompt-text" class="w-full bg-dark-bg/50 border border-dark-border rounded-lg px-4 py-2 text-gray-300 min-h-[6rem] max-h-40 overflow-y-auto font-mono text-sm whitespace-pre-wrap"></div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Instrucciones de Uso <span class="text-gray-500 font-normal">(solo lectura)</span></label>
                        <div id="edit-instructions" class="w-full bg-dark-bg/50 border border-dark-border rounded-lg px-4 py-2 text-gray-300 min-h-[3rem] max-h-24 overflow-y-auto prose prose-sm prose-invert"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Precio ($)</label>
                            <input type="number" id="edit-price" step="0.01" min="0" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Modelo IA</label>
                            <select id="edit-model" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                @foreach($models as $model)
                                    <option value="{{ $model->id }}">{{ $model->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Estado</label>
                            <select id="edit-status" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                <option value="active">Activo</option>
                                <option value="pending">Pendiente</option>
                                <option value="suspended">Suspendido</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Categoría</label>
                        <select id="edit-category" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                            <option value="">Sin categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="bg-dark-bg/50 border border-dark-border border-dashed rounded-lg p-4">
                        <div class="flex items-center gap-3 mb-3">
                            <input type="checkbox" id="edit-notify" class="w-4 h-4 accent-gold-400">
                            <label for="edit-notify" class="text-sm text-white font-medium cursor-pointer">Notificar al usuario sobre los cambios</label>
                        </div>
                        <div id="notify-notes-container" class="hidden">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Motivo de los cambios (se enviará al usuario)</label>
                            <textarea id="edit-admin-notes" rows="2" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 resize-none" placeholder="Explica brevemente qué cambios realizaste..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="p-4 border-t border-dark-border flex justify-end gap-3">
                <button type="button" onclick="toggleModal('modal-edit')" class="px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                    Cancelar
                </button>
                <button type="button" onclick="savePromptEdit()" class="px-6 py-2.5 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors flex items-center gap-2">
                    <ion-icon name="save-outline"></ion-icon>
                    Guardar Cambios
                </button>
            </div>
        </div>
    </div>
    <div id="modal-approve" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-approve')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center">
                    <ion-icon name="checkmark-circle" class="text-green-400 text-2xl"></ion-icon>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Aprobar y Publicar</h3>
                    <p class="text-sm text-gray-400" id="approve-prompt-title">Prompt</p>
                </div>
            </div>
            <p class="text-gray-300 mb-4">El prompt será publicado y visible para todos los usuarios. Se enviará una notificación al autor.</p>
            <input type="hidden" id="approve-id">
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Mensaje adicional (opcional)</label>
                <textarea id="approve-notes" rows="2" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 resize-none" placeholder="Ej: ¡Excelente trabajo!"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="toggleModal('modal-approve')" class="flex-1 px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                    Cancelar
                </button>
                <button type="button" onclick="confirmApprove()" class="flex-1 px-4 py-2.5 rounded-lg bg-green-500 text-white font-bold hover:bg-green-600 transition-colors flex items-center justify-center gap-2">
                    <ion-icon name="checkmark"></ion-icon>
                    Aprobar
                </button>
            </div>
        </div>
    </div>
    <div id="modal-reject" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-reject')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center">
                    <ion-icon name="close-circle" class="text-red-400 text-2xl"></ion-icon>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Rechazar / Suspender</h3>
                    <p class="text-sm text-gray-400" id="reject-prompt-title">Prompt</p>
                </div>
            </div>
            <p class="text-gray-300 mb-4">El prompt será suspendido y el autor recibirá una notificación con el motivo.</p>
            <input type="hidden" id="reject-id">
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Motivo del rechazo <span class="text-red-400">*</span></label>
                <textarea id="reject-notes" rows="3" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 resize-none" placeholder="Explica el motivo del rechazo..."></textarea>
                <p class="text-[10px] text-gray-500 mt-1">Mínimo 10 caracteres. Este mensaje se enviará al autor.</p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="toggleModal('modal-reject')" class="flex-1 px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                    Cancelar
                </button>
                <button type="button" onclick="confirmReject()" class="flex-1 px-4 py-2.5 rounded-lg bg-red-500 text-white font-bold hover:bg-red-600 transition-colors flex items-center justify-center gap-2">
                    <ion-icon name="ban"></ion-icon>
                    Rechazar
                </button>
            </div>
        </div>
    </div>
    <script>
        const csrfToken = '{{ csrf_token() }}';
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
            }, 4000);
        }
        function switchTab(tabName) {
            ['prompts', 'models', 'categories'].forEach(t => {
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
        document.getElementById('search-prompt').addEventListener('input', filterPrompts);
        document.getElementById('filter-model').addEventListener('change', filterPrompts);
        document.getElementById('filter-status').addEventListener('change', filterPrompts);
        function filterPrompts() {
            const search = document.getElementById('search-prompt').value.toLowerCase();
            const modelFilter = document.getElementById('filter-model').value;
            const statusFilter = document.getElementById('filter-status').value;
            document.querySelectorAll('#prompts-table tbody tr[id^="prompt-row-"]').forEach(row => {
                const title = row.dataset.title || '';
                const model = row.dataset.model || '';
                const status = row.dataset.status || '';
                const matchesSearch = title.includes(search);
                const matchesModel = !modelFilter || model === modelFilter;
                const matchesStatus = !statusFilter || status === statusFilter;
                row.style.display = (matchesSearch && matchesModel && matchesStatus) ? '' : 'none';
            });
        }
        document.getElementById('edit-notify').addEventListener('change', function() {
            document.getElementById('notify-notes-container').classList.toggle('hidden', !this.checked);
        });
        async function openEditModal(id) {
            try {
                const res = await fetch(`/admin/prompts/${id}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if(data.success) {
                    const p = data.prompt;
                    document.getElementById('edit-id').value = p.id;
                    document.getElementById('edit-title').value = p.title;
                    document.getElementById('edit-description').innerHTML = p.description || '<span class="text-gray-500">Sin descripción</span>';
                    document.getElementById('edit-prompt-text').textContent = p.prompt_text || 'Sin texto de prompt';
                    document.getElementById('edit-instructions').innerHTML = p.instructions || '<span class="text-gray-500">Sin instrucciones</span>';
                    document.getElementById('edit-price').value = p.price;
                    document.getElementById('edit-model').value = p.ai_model_id;
                    document.getElementById('edit-status').value = p.status;
                    document.getElementById('edit-category').value = p.category_id || '';
                    document.getElementById('edit-notify').checked = false;
                    document.getElementById('edit-admin-notes').value = '';
                    document.getElementById('notify-notes-container').classList.add('hidden');
                    const imgUrl = p.image_url || `https://ui-avatars.com/api/?name=${encodeURIComponent(p.title)}&background=1e293b&color=ffc800`;
                    document.getElementById('edit-image-preview').style.backgroundImage = `url('${imgUrl}')`;
                    toggleModal('modal-edit');
                }
            } catch(e) {
                console.error(e);
                showAlert('Error al cargar los datos del prompt', 'error');
            }
        }
        async function savePromptEdit() {
            const id = document.getElementById('edit-id').value;
            const notifyUser = document.getElementById('edit-notify').checked;
            const payload = {
                title: document.getElementById('edit-title').value,
                description: document.getElementById('edit-description').value,
                prompt_text: document.getElementById('edit-prompt-text').value,
                instructions: document.getElementById('edit-instructions').value,
                price: parseFloat(document.getElementById('edit-price').value),
                ai_model_id: document.getElementById('edit-model').value,
                status: document.getElementById('edit-status').value,
                category_id: document.getElementById('edit-category').value || null,
                notify_user: notifyUser,
                admin_notes: notifyUser ? document.getElementById('edit-admin-notes').value : null
            };
            try {
                const res = await fetch(`/admin/prompts/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if(data.success) {
                    toggleModal('modal-edit');
                    showAlert(data.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Error al guardar', 'error');
                }
            } catch(e) {
                console.error(e);
                showAlert('Error al guardar los cambios', 'error');
            }
        }
        function openApproveModal(id, title) {
            document.getElementById('approve-id').value = id;
            document.getElementById('approve-prompt-title').textContent = title;
            document.getElementById('approve-notes').value = '';
            toggleModal('modal-approve');
        }
        async function confirmApprove() {
            const id = document.getElementById('approve-id').value;
            const notes = document.getElementById('approve-notes').value;
            try {
                const res = await fetch(`/admin/prompts/${id}/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ admin_notes: notes })
                });
                const data = await res.json();
                if(data.success) {
                    toggleModal('modal-approve');
                    showAlert(data.message);
                    updateStatusBadge(id, 'active');
                } else {
                    showAlert(data.message || 'Error al aprobar', 'error');
                }
            } catch(e) {
                console.error(e);
                showAlert('Error al aprobar el prompt', 'error');
            }
        }
        function openRejectModal(id, title) {
            document.getElementById('reject-id').value = id;
            document.getElementById('reject-prompt-title').textContent = title;
            document.getElementById('reject-notes').value = '';
            toggleModal('modal-reject');
        }
        async function confirmReject() {
            const id = document.getElementById('reject-id').value;
            const notes = document.getElementById('reject-notes').value;
            if(notes.length < 10) {
                showAlert('El motivo debe tener al menos 10 caracteres', 'error');
                return;
            }
            try {
                const res = await fetch(`/admin/prompts/${id}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ admin_notes: notes })
                });
                const data = await res.json();
                if(data.success) {
                    toggleModal('modal-reject');
                    showAlert(data.message);
                    updateStatusBadge(id, 'suspended');
                } else {
                    showAlert(data.message || 'Error al rechazar', 'error');
                }
            } catch(e) {
                console.error(e);
                showAlert('Error al rechazar el prompt', 'error');
            }
        }
        function updateStatusBadge(id, status) {
            const cell = document.getElementById(`prompt-status-${id}`);
            const row = document.getElementById(`prompt-row-${id}`);
            if(row) row.dataset.status = status;
            const badges = {
                'active': '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Activo</span>',
                'pending': '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Pendiente</span>',
                'suspended': '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">Suspendido</span>'
            };
            if(cell) cell.innerHTML = badges[status] || badges['suspended'];
        }
        // Funciones para el modal de modelos
        function getSelectedTypes() {
            const checkboxes = document.querySelectorAll('input[name="model-type"]:checked');
            return Array.from(checkboxes).map(cb => cb.value);
        }

        function setSelectedTypes(types) {
            // Limpiar todos los checkboxes primero
            document.querySelectorAll('input[name="model-type"]').forEach(cb => cb.checked = false);
            // Marcar los tipos seleccionados
            if (typeof types === 'string') {
                types = types.split(',').map(t => t.trim());
            }
            if (Array.isArray(types)) {
                types.forEach(type => {
                    const cb = document.querySelector(`input[name="model-type"][value="${type}"]`);
                    if (cb) cb.checked = true;
                });
            }
        }

        function resetModelModal() {
            document.getElementById('model-edit-id').value = '';
            document.getElementById('model-name').value = '';
            document.getElementById('model-developer').value = '';
            document.querySelectorAll('input[name="model-type"]').forEach(cb => cb.checked = false);
            document.getElementById('modal-model-title').textContent = 'Agregar Nuevo Modelo IA';
        }

        function closeModelModal() {
            toggleModal('modal-model');
            resetModelModal();
        }

        function openEditModelModal(id) {
            const card = document.getElementById(`model-card-${id}`);
            if (!card) return;

            const name = card.dataset.name;
            const type = card.dataset.type;
            const developer = card.dataset.developer;

            document.getElementById('model-edit-id').value = id;
            document.getElementById('model-name').value = name;
            document.getElementById('model-developer').value = developer;
            setSelectedTypes(type);
            document.getElementById('modal-model-title').textContent = 'Editar Modelo IA';
            toggleModal('modal-model');
        }

        function saveModel(event) {
            event.preventDefault();
            const editId = document.getElementById('model-edit-id').value;
            const name = document.getElementById('model-name').value;
            const types = getSelectedTypes();
            const developer = document.getElementById('model-developer').value;

            if (types.length === 0) {
                showAlert('Debes seleccionar al menos un tipo de salida', 'error');
                return;
            }

            const type = types.join(',');
            const isEdit = editId && editId !== '';
            const url = isEdit
                ? `/admin/prompts/models/${editId}`
                : '{{ route("admin.prompts.models.store") }}';
            const method = isEdit ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name, type, developer })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    closeModelModal();
                    showAlert(data.message);

                    if (isEdit) {
                        // Actualizar la tarjeta existente
                        const card = document.getElementById(`model-card-${editId}`);
                        if (card) {
                            card.dataset.name = name;
                            card.dataset.type = type;
                            card.dataset.developer = developer;
                            document.getElementById(`model-name-${editId}`).textContent = name;
                            document.getElementById(`model-developer-${editId}`).textContent = developer || 'Desconocido';

                            // Actualizar los tipos de salida
                            const typesContainer = document.getElementById(`model-types-${editId}`);
                            if (typesContainer) {
                                typesContainer.innerHTML = types.map(t =>
                                    `<span class="text-xs text-gray-500 bg-dark-bg px-2 py-1 rounded">${t.charAt(0).toUpperCase() + t.slice(1)}</span>`
                                ).join('');
                            }
                        }
                        // Actualizar el select de filtro
                        const select = document.getElementById('filter-model');
                        for (let i = 0; i < select.options.length; i++) {
                            if (select.options[i].value == editId) {
                                select.options[i].text = name;
                                break;
                            }
                        }
                    } else {
                        // Agregar nueva tarjeta
                        const grid = document.getElementById('models-grid');
                        const typeBadges = types.map(t =>
                            `<span class="text-xs text-gray-500 bg-dark-bg px-2 py-1 rounded">${t.charAt(0).toUpperCase() + t.slice(1)}</span>`
                        ).join('');
                        const newCard = `
                            <div id="model-card-${data.model.id}" class="bg-dark-card border border-dark-border rounded-xl p-5 flex items-start justify-between group hover:border-gold-400/30 transition-all animate-fade-in" data-name="${data.model.name}" data-type="${data.model.type}" data-developer="${data.model.developer || ''}">
                                <div class="flex gap-4">
                                    <div class="w-12 h-12 rounded-lg bg-green-500/10 flex items-center justify-center text-green-400 text-2xl">
                                        <ion-icon name="planet-outline"></ion-icon>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-white text-lg" id="model-name-${data.model.id}">${data.model.name}</h3>
                                        <div class="flex flex-wrap gap-1 mt-1" id="model-types-${data.model.id}">
                                            ${typeBadges}
                                        </div>
                                        <p class="text-sm text-gray-400 mt-2" id="model-developer-${data.model.id}">${data.model.developer || 'Desconocido'}</p>
                                    </div>
                                </div>
                                <div class="flex gap-1">
                                    <button onclick="openEditModelModal(${data.model.id})" class="p-2 text-gray-400 hover:text-gold-400 transition-colors" title="Editar">
                                        <ion-icon name="create-outline"></ion-icon>
                                    </button>
                                    <button onclick="deleteModel(${data.model.id})" class="p-2 text-gray-400 hover:text-red-400 transition-colors" title="Eliminar">
                                        <ion-icon name="trash-outline"></ion-icon>
                                    </button>
                                </div>
                            </div>
                        `;
                        grid.insertAdjacentHTML('beforeend', newCard);
                        const select = document.getElementById('filter-model');
                        const option = document.createElement('option');
                        option.value = data.model.id;
                        option.text = data.model.name;
                        select.add(option);
                    }
                } else {
                    showAlert(data.message || 'Error al guardar', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error al guardar el modelo', 'error');
            });
        }
        function deleteModel(id) {
            if(!confirm('¿Eliminar modelo?')) return;
            fetch(`/admin/prompts/models/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    document.getElementById(`model-card-${id}`).remove();
                    showAlert(data.message);
                    const select = document.getElementById('filter-model');
                    for (let i = 0; i < select.options.length; i++) {
                        if (select.options[i].value == id) {
                            select.remove(i);
                            break;
                        }
                    }
                }
            });
        }
        function addCategory(event) {
            event.preventDefault();
            const name = document.getElementById('category-name').value;
            const slug = document.getElementById('category-slug').value;
            fetch('{{ route("admin.prompts.categories.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name, slug })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    toggleModal('modal-category');
                    showAlert(data.message);
                    const tbody = document.getElementById('categories-table-body');
                    const newRow = `
                        <tr id="category-row-${data.category.id}" class="hover:bg-dark-hover/50 transition-colors animate-fade-in">
                            <td class="p-4"><span class="font-bold text-white">${data.category.name}</span></td>
                            <td class="p-4 text-gray-400">${data.category.slug}</td>
                            <td class="p-4"><span class="bg-dark-bg px-2 py-1 rounded text-xs text-gray-300">0 prompts</span></td>
                            <td class="p-4 text-center">
                                <button onclick="deleteCategory(${data.category.id})" class="text-gray-400 hover:text-red-400"><ion-icon name="trash-outline" class="text-lg"></ion-icon></button>
                            </td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('beforeend', newRow);
                    document.getElementById('category-name').value = '';
                    document.getElementById('category-slug').value = '';
                }
            });
        }
        function deleteCategory(id) {
            if(!confirm('¿Eliminar categoría?')) return;
            fetch(`/admin/prompts/categories/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    document.getElementById(`category-row-${id}`).remove();
                    showAlert(data.message);
                }
            });
        }

        // Funciones para editar categorías
        function openEditCategoryModal(id) {
            const row = document.getElementById(`category-row-${id}`);
            if (!row) return;

            const name = row.dataset.name;
            const slug = row.dataset.slug;

            document.getElementById('edit-category-id').value = id;
            document.getElementById('edit-category-name').value = name;
            document.getElementById('edit-category-slug').value = slug;
            toggleModal('modal-edit-category');
        }

        function updateCategory(event) {
            event.preventDefault();
            const id = document.getElementById('edit-category-id').value;
            const name = document.getElementById('edit-category-name').value;
            const slug = document.getElementById('edit-category-slug').value;

            fetch(`/admin/prompts/categories/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name, slug })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    toggleModal('modal-edit-category');
                    showAlert(data.message);

                    // Actualizar la fila en la tabla
                    const row = document.getElementById(`category-row-${id}`);
                    if (row) {
                        row.dataset.name = name;
                        row.dataset.slug = slug;
                        document.getElementById(`category-name-${id}`).textContent = name;
                        document.getElementById(`category-slug-${id}`).textContent = slug;
                    }

                    // Actualizar el select de categorías en el modal de edición
                    const editCategorySelect = document.getElementById('edit-category');
                    if (editCategorySelect) {
                        for (let i = 0; i < editCategorySelect.options.length; i++) {
                            if (editCategorySelect.options[i].value == id) {
                                editCategorySelect.options[i].text = name;
                                break;
                            }
                        }
                    }
                } else {
                    showAlert(data.message || 'Error al actualizar', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error al actualizar la categoría', 'error');
            });
        }
        function deletePrompt(id) {
            if(!confirm('¿Eliminar permanentemente este prompt?')) return;
            fetch(`/admin/prompts/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    document.getElementById(`prompt-row-${id}`).remove();
                    showAlert(data.message);
                }
            });
        }
    </script>
@endsection
