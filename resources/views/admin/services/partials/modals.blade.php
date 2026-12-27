
<div id="modal-category" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-category')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
        <h3 id="modal-category-title" class="text-xl font-bold text-white mb-4">Nueva Categoría de Servicio</h3>
        <form id="form-category" action="{{ route('admin.services.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div id="method-category"></div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                <input type="text" name="name" id="cat-name" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: Redacción">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Categoría Padre (Opcional)</label>
                <select name="parent_id" id="cat-parent" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 cursor-pointer">
                    <option value="">Ninguna (Categoría Principal)</option>
                    @foreach($categories->whereNull('parent_id') as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-500 mt-1">Selecciona una padre para crear una subcategoría.</p>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="button" onclick="toggleModal('modal-category')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar</button>
            </div>
        </form>
    </div>
</div>


<div id="modal-service" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleModal('modal-service')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
        <h3 class="text-xl font-bold text-white mb-4">Editar Servicio</h3>
        <form id="form-service" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Categoría</label>
                <select name="category_id" id="service-category" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 cursor-pointer">
                    <option value="">Selecciona una categoría</option>
                    @foreach($categories as $cat)
                        @if($cat->children->count() > 0)
                            <optgroup label="{{ $cat->name }}">
                                @foreach($cat->children as $child)
                                    <option value="{{ $child->id }}">{{ $child->name }}</option>
                                @endforeach
                            </optgroup>
                        @else
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Slug</label>
                <input type="text" name="slug" id="service-slug" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: mi-servicio-genial">
                <p class="text-[10px] text-gray-500 mt-1">El slug se usa en la URL amigable del servicio.</p>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="button" onclick="toggleModal('modal-service')" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
