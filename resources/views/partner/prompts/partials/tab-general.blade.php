
<div id="view-general" class="max-w-4xl mx-auto space-y-8 animate-fade-in">
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <h2 class="text-xl font-bold text-white mb-6">Información General</h2>
        <div class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Título del Prompt</label>
                        <input type="text" id="prompt-title" value="{{ $prompt->title ?? '' }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Modelo de IA</label>
                            <select id="prompt-model" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                @foreach($aiModels ?? [] as $model)
                                <option value="{{ $model->id }}" {{ ($prompt->ai_model_id ?? '') == $model->id ? 'selected' : '' }}>{{ $model->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Categoría</label>
                            <select id="prompt-category" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ ($prompt->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>


                <div class="lg:col-span-1">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Portada del Prompt</label>
                    <div class="space-y-3">
                        <div class="relative w-full aspect-video rounded-xl overflow-hidden border-2 border-dashed border-gray-700 bg-dark-input flex items-center justify-center group cursor-pointer hover:border-gold-400 transition-colors" onclick="document.getElementById('cover-input').click()">
                            @if($prompt->image_path)
                            <img src="{{ $prompt->fileUrl($prompt->image_path) }}" id="cover-preview" class="w-full h-full object-cover">
                            @else
                            <div class="text-center p-4" id="cover-placeholder">
                                <ion-icon name="cloud-upload-outline" class="text-4xl text-gray-600 mb-2 group-hover:text-gold-400 transition-colors"></ion-icon>
                                <p class="text-xs text-gray-500 group-hover:text-white transition-colors">Click para subir portada</p>
                            </div>
                            <img src="" id="cover-preview" class="w-full h-full object-cover hidden">
                            @endif


                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                <span class="text-white text-xs font-bold bg-black/50 px-3 py-1 rounded-full backdrop-blur-sm">Cambiar Imagen</span>
                            </div>
                        </div>
                        <input type="file" id="cover-input" class="hidden" onchange="changeCover(this)">
                        <p class="text-[10px] text-gray-500 text-center">Recomendado: 16:9, Formatos según configuración, Max {{ round((\App\Models\Setting::get('max_image_size') ?? 10240) / 1024) }}MB</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-400 mb-2">Descripción Corta</label>
        <textarea id="prompt-description" rows="3" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors resize-none">{{ $prompt->description ?? '' }}</textarea>
    </div>

    <div id="gallery-section" class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
         <h2 class="text-xl font-bold text-white mb-2">Galería de Resultados</h2>
         <p class="text-xs text-gray-500 mb-6">Sube entre 3 y 9 imágenes generadas con tu prompt para mostrar su potencial.</p>
         <div id="gallery-container" class="grid grid-cols-2 md:grid-cols-4 gap-4">

            @foreach($prompt->images ?? [] as $image)
            <div class="relative aspect-square rounded-xl overflow-hidden group border border-gray-700 hover:border-gold-400 transition-colors" id="image-{{ $image->id }}">
                <img src="{{ $prompt->fileUrl($image->image_path) ?? asset('storage/'.$image->image_path) }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity">
                    <button onclick="deleteImage({{ $image->id }})" class="p-2 bg-red-500 text-white rounded-lg hover:scale-110 transition-transform" title="Eliminar imagen">
                        <ion-icon name="trash"></ion-icon>
                    </button>
                </div>
            </div>
            @endforeach


            <div class="relative aspect-square rounded-xl overflow-hidden group border border-dark-border bg-dark-input flex items-center justify-center cursor-pointer hover:border-gold-400 hover:text-gold-400 text-gray-500 transition-colors" onclick="document.getElementById('prompt-image-input').click()">
                <div class="flex flex-col items-center">
                    <ion-icon name="add-circle" class="text-3xl mb-1"></ion-icon>
                    <span class="text-xs font-bold">Añadir Imagen</span>
                </div>
            </div>
            <input type="file" id="prompt-image-input" class="hidden" multiple>
         </div>
    </div>
</div>
