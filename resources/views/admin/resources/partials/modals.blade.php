<div id="modal-type" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-type')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
        <h3 id="modal-type-title" class="text-xl font-bold text-white mb-4">Nuevo Tipo de Recurso</h3>
        <form id="form-type" class="space-y-4" action="{{ route('admin.resources.types.store') }}" method="POST">
            @csrf
            <div id="method-type"></div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                <input type="text" name="name" id="type-name" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: Plugins WordPress" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Slug</label>
                <input type="text" name="slug" id="type-slug" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: plugins-wordpress" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Icono (Ionicons)</label>
                <input type="text" name="icon" id="type-icon" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: logo-wordpress">
            </div>
            <div class="pt-2 flex gap-3">
                <button type="button" onclick="toggleModal('modal-type')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
            </div>
        </form>
    </div>
</div>
<div id="modal-category" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-category')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
        <h3 id="modal-category-title" class="text-xl font-bold text-white mb-4">Nueva Categoría</h3>
        <form id="form-category" class="space-y-4" action="{{ route('admin.resources.categories.store') }}" method="POST">
            @csrf
            <div id="method-category"></div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                <input type="text" name="name" id="category-name" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: E-commerce" required>
            </div>
            <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Categoría Padre (Opcional)</label>
                    <select name="parent_id" id="category-parent" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        <option value="">Ninguna (Principal)</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Slug</label>
                <input type="text" name="slug" id="category-slug" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: e-commerce" required>
            </div>
            <div class="pt-2 flex gap-3">
                <button type="button" onclick="toggleModal('modal-category')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
            </div>
        </form>
    </div>
</div>
<div id="modal-usage" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-usage')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
        <h3 id="modal-usage-title" class="text-xl font-bold text-white mb-4">Nuevo Tipo de Uso</h3>
        <form id="form-usage" class="space-y-4" action="{{ route('admin.resources.usages.store') }}" method="POST">
            @csrf
            <div id="method-usage"></div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                <input type="text" name="name" id="usage-name" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: Comercial" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Descripción</label>
                <textarea name="description" id="usage-description" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 resize-none h-20"></textarea>
            </div>
            <div class="pt-2 flex gap-3">
                <button type="button" onclick="toggleModal('modal-usage')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
            </div>
        </form>
    </div>
</div>
<div id="modal-license" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-license')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
        <h3 id="modal-license-title" class="text-xl font-bold text-white mb-4">Nueva Licencia</h3>
        <form id="form-license" class="space-y-4" action="{{ route('admin.resources.licenses.store') }}" method="POST">
            @csrf
            <div id="method-license"></div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                <input type="text" name="name" id="license-name" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: MIT" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">URL de Referencia</label>
                <input type="url" name="reference_url" id="license-url" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="https://...">
            </div>
            <div class="pt-2 flex gap-3">
                <button type="button" onclick="toggleModal('modal-license')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
            </div>
        </form>
    </div>
</div>
<div id="modal-specs" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-specs')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-3xl bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-bold text-white">Especificaciones para <span id="modal-specs-title" class="text-gold-400">Tipo</span></h3>
                <p class="text-xs text-gray-500">Define los campos adicionales que se solicitarán al crear este recurso.</p>
            </div>
            <button onclick="toggleModal('modal-specs')" class="text-gray-400 hover:text-white"><ion-icon name="close" class="text-2xl"></ion-icon></button>
        </div>
        <input type="hidden" id="current_type_id" value="">
        <div class="bg-dark-bg border border-dark-border rounded-lg overflow-hidden mb-6">
            <table class="w-full text-left text-sm">
                 <thead class="bg-dark-hover/30 text-xs uppercase text-gray-400">
                    <tr>
                        <th class="p-3 w-8"></th>
                        <th class="p-3">Etiqueta</th>
                        <th class="p-3">Tipo</th>
                        <th class="p-3">Icono</th>
                        <th class="p-3 text-center">Link</th>
                        <th class="p-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="specs_table_body" class="divide-y divide-dark-border text-gray-300">
                    <tr><td colspan="6" class="p-3 text-center text-gray-500">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="bg-dark-bg/50 border border-dark-border border-dashed rounded-lg p-4" id="spec-form-container">
            <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2" id="spec-form-title"><ion-icon name="add"></ion-icon> Agregar Nueva Especificación</h4>
            <input type="hidden" id="edit_spec_id" value="">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-1">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre del Campo</label>
                    <input type="text" id="new_spec_label" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 text-sm" placeholder="Ej: Autor">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tipo de Dato</label>
                    <select id="new_spec_type" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 text-sm">
                        <option value="text">Texto Corto</option>
                        <option value="text_link">Texto con Enlace</option>
                        <option value="number">Número</option>
                        <option value="date">Fecha</option>
                        <option value="boolean">Si/No</option>
                        <option value="url">URL / Enlace</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Icono (ion-icon)</label>
                    <input type="text" id="new_spec_icon" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 text-sm" placeholder="briefcase-outline">
                </div>
                <div class="flex items-end gap-2">
                    <label class="flex items-center gap-2 cursor-pointer bg-dark-bg border border-dark-border rounded-lg px-3 py-2">
                        <input type="checkbox" id="new_spec_link_button" class="w-4 h-4 accent-gold-400">
                        <span class="text-xs text-gray-400">Link Botón</span>
                    </label>
                </div>
            </div>
            <div class="mt-3 flex justify-end gap-2">
                <button onclick="cancelEditSpec()" id="cancel-edit-btn" class="hidden bg-dark-hover hover:bg-dark-border text-gray-400 font-bold py-1.5 px-4 rounded-lg text-sm transition-colors">Cancelar</button>
                <button onclick="saveSpec()" id="save-spec-btn" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-1.5 px-4 rounded-lg text-sm transition-colors">Agregar Campo</button>
            </div>
        </div>
    </div>
</div>
<div id="modal-resource-view" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-resource-view')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-3xl bg-dark-card border border-dark-border rounded-xl shadow-2xl animate-fade-in-up max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex justify-between items-center p-6 border-b border-dark-border">
            <div>
                <h3 class="text-xl font-bold text-white">Notas del Partner</h3>
                <p class="text-xs text-gray-500">Comentarios enviados al momento de solicitar revisión</p>
            </div>
            <button onclick="toggleModal('modal-resource-view')" class="text-gray-400 hover:text-white">
                <ion-icon name="close" class="text-2xl"></ion-icon>
            </button>
        </div>
        <div class="p-6" id="resource-view-content">
            <p class="text-gray-300" id="partner-notes-content">Sin comentarios</p>
        </div>
        <div class="p-4 border-t border-dark-border flex justify-end">
            <button onclick="toggleModal('modal-resource-view')" class="px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                Cerrar
            </button>
        </div>
    </div>
</div>
<div id="modal-status" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-status')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-xl font-bold text-white" id="status-modal-title">Cambiar Estado</h3>
                <p class="text-xs text-gray-500" id="status-modal-subtitle">Proporciona un motivo opcional</p>
            </div>
            <button onclick="toggleModal('modal-status')" class="text-gray-400 hover:text-white">
                <ion-icon name="close" class="text-2xl"></ion-icon>
            </button>
        </div>
        <form id="status-form">
            <input type="hidden" id="status-resource-id">
            <input type="hidden" id="status-new-value">
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Motivo / Comentarios (opcional)</label>
                <textarea id="admin-notes" rows="3"
                    class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 resize-none"
                    placeholder="Ej: El archivo no cumple con los requisitos..."></textarea>
                <p class="text-[10px] text-gray-500 mt-1">Se enviará por email al partner</p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="toggleModal('modal-status')" class="flex-1 px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                    Cancelar
                </button>
                <button type="submit" id="status-submit-btn" class="flex-1 px-4 py-2.5 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors flex items-center justify-center gap-2">
                    <ion-icon name="checkmark"></ion-icon>
                    <span>Confirmar</span>
                </button>
            </div>
        </form>
    </div>
</div>
<div id="modal-edit-resource" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-edit-resource')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-xl font-bold text-white">Editar Recurso</h3>
                <p class="text-xs text-gray-500">Modifica título, precio, enlace, tipo y categoría</p>
            </div>
            <button onclick="toggleModal('modal-edit-resource')" class="text-gray-400 hover:text-white">
                <ion-icon name="close" class="text-2xl"></ion-icon>
            </button>
        </div>
        <form id="edit-resource-form" class="space-y-4">
            <input type="hidden" id="edit-resource-id">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Título</label>
                <input type="text" id="edit-resource-title" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Precio ($)</label>
                <div class="flex gap-2">
                    <input type="number" id="edit-resource-price" step="0.01" min="0" required class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    <button type="button" onclick="document.getElementById('edit-resource-price').value = '0'" class="px-3 py-2 bg-green-500/10 text-green-400 border border-green-500/20 rounded-lg text-sm hover:bg-green-500/20 transition-colors">
                        Gratis
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Enlace (Slug)</label>
                <input type="text" id="edit-resource-slug" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tipo</label>
                    <select id="edit-resource-type" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        <option value="">Selecciona un tipo</option>
                        @foreach($types as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Categoría</label>
                    <select id="edit-resource-category" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        <option value="">Selecciona una categoría</option>
                        @foreach($categories->whereNull('parent_id') as $c)
                            <option value="{{ $c->id }}" class="font-bold">{{ $c->name }}</option>
                            @foreach($c->children as $child)
                                <option value="{{ $child->id }}">&nbsp;&nbsp;&nbsp;&nbsp;↳ {{ $child->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="bg-dark-bg/50 border border-dark-border border-dashed rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <input type="checkbox" id="edit-resource-notify" class="w-4 h-4 accent-gold-400">
                    <label for="edit-resource-notify" class="text-sm text-white font-medium cursor-pointer">Notificar al usuario sobre los cambios</label>
                </div>
                <div id="edit-resource-notes-container" class="hidden">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Motivo del cambio (se enviará al usuario)</label>
                    <textarea id="edit-resource-notes" rows="2" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 resize-none" placeholder="Ej: Se ajustó el precio según la política..."></textarea>
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="toggleModal('modal-edit-resource')" class="flex-1 px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                    Cancelar
                </button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors flex items-center justify-center gap-2">
                    <ion-icon name="save-outline"></ion-icon>
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>
