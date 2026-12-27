
@php
    $serviceSlugLocked = filled($service->slug_locked_at ?? null);
@endphp
<div id="view-general" class="max-w-4xl mx-auto space-y-8 animate-fade-in">
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <h2 class="text-xl font-bold text-white mb-6">Información Básica</h2>
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Título del Servicio</label>
                <input type="text" id="service-title" value="{{ $service->title ?? '' }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej. Diseño y Desarrollo de Landing Page Profesional">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">URL personalizada</label>
                <div class="flex items-center rounded-lg border border-dark-border bg-dark-input focus-within:border-gold-400 transition-colors overflow-hidden">
                    <span class="px-4 py-3 text-sm text-gray-500 border-r border-dark-border whitespace-nowrap">{{ url('/servicio') }}/</span>
                    <input
                        type="text"
                        id="service-slug"
                        value="{{ $service->slug ?? '' }}"
                        class="w-full bg-transparent px-4 py-3 text-white focus:outline-none {{ $serviceSlugLocked ? 'cursor-not-allowed opacity-60' : '' }}"
                        placeholder="diseno-y-desarrollo-landing-page"
                        autocomplete="off"
                        spellcheck="false"
                        {{ $serviceSlugLocked ? 'disabled' : '' }}
                    >
                </div>
                <p class="text-xs text-gray-500 mt-2">
                    @if($serviceSlugLocked)
                        La URL quedó bloqueada porque este servicio ya fue publicado. Aunque cambies el título, el enlace se mantendrá igual para cuidar el SEO.
                    @else
                        Puedes personalizar la URL antes de publicar. Si la dejas vacía, se generará automáticamente desde el título.
                    @endif
                </p>
                <div id="service-slug-status" class="hidden mt-2 items-center gap-2 text-xs">
                    <span id="service-slug-status-dot" class="w-2 h-2 rounded-full bg-gray-500"></span>
                    <span id="service-slug-status-text" class="text-gray-500">Comprobando disponibilidad...</span>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Curso relacionado</label>
                <select id="service-related-course" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    <option value="">Sin curso relacionado</option>
                    @foreach(($courses ?? []) as $course)
                        <option value="{{ $course->id }}" {{ (string) ($service->related_course_id ?? '') === (string) $course->id ? 'selected' : '' }}>
                            {{ $course->title }}{{ $course->status === 'published' ? '' : ' (No publicado)' }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-2">
                    Vincula este servicio con uno de tus cursos para mostrar un botón público de acceso directo cuando el curso esté publicado.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Categoría</label>
                    <select id="service-category" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                        @foreach($categories ?? [] as $category)
                            @if($category->children->count() > 0)

                                <optgroup label="{{ $category->name }}">
                                    @foreach($category->children as $child)
                                        <option value="{{ $child->id }}" {{ ($service->category_id ?? '') == $child->id ? 'selected' : '' }}>{{ $child->name }}</option>
                                    @endforeach
                                </optgroup>
                            @else

                                <option value="{{ $category->id }}" {{ ($service->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Idiomas (Soporte)</label>
                    <input type="text" id="service-languages" value="{{ $service->languages ?? 'Español, Inglés' }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej: Español, Inglés">
                </div>
            </div>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
         <h2 class="text-xl font-bold text-white mb-2">Galería Multimedia</h2>
         <p class="text-xs text-gray-500 mb-6">Sube imágenes que representen tu servicio. La primera será la portada.</p>
         <div id="service-gallery-container" class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="relative aspect-video rounded-xl overflow-hidden group border border-gold-400/50 cursor-pointer" id="cover-image-container" onclick="document.getElementById('cover-image-upload').click()">
                @if(isset($service) && $service->image_url)
                <img src="{{ $service->image_url }}" class="w-full h-full object-cover" id="cover-image-preview">
                @else
                <img src="https://images.unsplash.com/photo-1547658719-da2b51169166?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover" id="cover-image-preview">
                @endif
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity">
                    <button type="button" class="p-2 bg-red-500 text-white rounded-lg hover:scale-110 transition-transform"><ion-icon name="trash"></ion-icon></button>
                    <span class="absolute top-2 left-2 bg-gold-400 text-black text-[10px] font-bold px-2 py-0.5 rounded">Portada</span>
                </div>
                <input type="file" id="cover-image-upload" class="hidden" accept="image/*" onchange="uploadCoverImage(this)">
            </div>
            @foreach(($service->images ?? []) as $image)
            <div class="relative aspect-video rounded-xl overflow-hidden group border border-dark-border hover:border-gold-400 transition-colors animate-fade-in" id="service-gallery-image-{{ $image->id }}">
                <img src="{{ $image->image_url }}" class="w-full h-full object-cover" alt="Galería del servicio">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity">
                    <button type="button" onclick="deleteServiceGalleryImage({{ $image->id }})" class="p-2 bg-red-500 text-white rounded-lg hover:scale-110 transition-transform" title="Eliminar imagen">
                        <ion-icon name="trash"></ion-icon>
                    </button>
                </div>
            </div>
            @endforeach
            <div id="service-gallery-add-tile" class="relative aspect-video rounded-xl overflow-hidden group border border-dark-border bg-dark-input flex items-center justify-center cursor-pointer hover:border-gold-400 hover:text-gold-400 text-gray-500 transition-colors" onclick="document.getElementById('gallery-upload').click()">
                <div class="flex flex-col items-center">
                    <ion-icon name="add-circle" class="text-3xl mb-1"></ion-icon>
                    <span class="text-xs font-bold">Añadir Imagen</span>
                </div>
            </div>
            <input type="file" id="gallery-upload" class="hidden" accept="image/*" multiple>
         </div>
    </div>
    @php
        $serviceHasUploadedVideo = filled($service->promo_video_path ?? null);
        $serviceHasExternalVideo = filled($service->promo_video_url ?? null) && ! $serviceHasUploadedVideo;
        $serviceVideoSource = $serviceHasUploadedVideo ? 'upload' : 'url';
        $serviceVideoLabel = $serviceHasUploadedVideo
            ? (str_contains((string) ($service->promo_video_url ?? ''), 'mediadelivery.net') ? 'Video subido a Bunny Stream' : 'Video subido al almacenamiento local')
            : 'Video externo configurado';
    @endphp
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8 space-y-6">
        <div>
            <h2 class="text-xl font-bold text-white mb-2">Video y Demo</h2>
            <p class="text-xs text-gray-500">Agrega un video promocional por URL o archivo, y opcionalmente un enlace de demo para mostrarlo en la ficha del servicio.</p>
        </div>
        <div class="space-y-4">
            <div class="flex gap-2 border-b border-dark-border">
                <button type="button" id="service-video-tab-upload" onclick="toggleServiceVideoSource('upload')" class="pb-2 text-sm font-bold transition-colors {{ $serviceVideoSource === 'upload' ? 'text-gold-400 border-b-2 border-gold-400' : 'text-gray-500 hover:text-white' }}">
                    Subir Video
                </button>
                <button type="button" id="service-video-tab-url" onclick="toggleServiceVideoSource('url')" class="pb-2 text-sm font-bold transition-colors {{ $serviceVideoSource === 'url' ? 'text-gold-400 border-b-2 border-gold-400' : 'text-gray-500 hover:text-white' }}">
                    URL de Video
                </button>
            </div>
            <div id="service-video-upload-section" class="space-y-4 {{ $serviceVideoSource !== 'upload' ? 'hidden' : '' }}">
                <div id="service-video-info" class="{{ $serviceHasUploadedVideo ? '' : 'hidden' }} flex items-center gap-3 p-3 rounded-lg border border-gold-400/30 bg-gold-400/5">
                    <ion-icon name="videocam" class="text-gold-400 text-xl"></ion-icon>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">Video Promocional</p>
                        <p id="service-video-info-text" class="text-xs text-gray-500">{{ $serviceVideoLabel }}</p>
                    </div>
                    <button type="button" onclick="removeServiceVideo()" class="text-gray-400 hover:text-red-500 transition-colors">
                        <ion-icon name="trash"></ion-icon>
                    </button>
                </div>
                <div id="service-video-progress" class="hidden">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-medium text-gold-400">Subiendo video...</span>
                        <span class="text-sm font-medium text-gold-400" id="service-video-progress-text">0%</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2.5">
                        <div id="service-video-progress-bar" class="bg-gold-400 h-2.5 rounded-full transition-all" style="width: 0%"></div>
                    </div>
                </div>
                <label class="w-full py-3 rounded-lg border border-dashed border-dark-border text-gray-400 text-sm font-bold hover:bg-dark-hover hover:text-white transition-all cursor-pointer flex items-center justify-center gap-2">
                    <ion-icon name="cloud-upload"></ion-icon>
                    <span>+ Subir Nuevo Video</span>
                    <input type="file" id="service-video-file" accept="video/mp4,video/mov,video/avi,video/webm,video/*" class="hidden">
                </label>
                <p class="text-[10px] text-gray-500">
                    Si Bunny Stream está activo, se utiliza el flujo actual de Bunny. Si está desactivado, el video se guarda localmente.
                </p>
                <input type="hidden" id="service-video-url" value="{{ $serviceHasUploadedVideo ? ($service->promo_video_url ?? '') : '' }}">
                <input type="hidden" id="service-video-path" value="{{ $serviceHasUploadedVideo ? ($service->promo_video_path ?? '') : '' }}">
            </div>
            <div id="service-video-url-section" class="space-y-3 {{ $serviceVideoSource !== 'url' ? 'hidden' : '' }}">
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-2">URL del Video</label>
                    <input
                        type="url"
                        id="service-video-external-url"
                        value="{{ $serviceHasExternalVideo ? ($service->promo_video_url ?? '') : '' }}"
                        placeholder="https://youtube.com/... https://vimeo.com/... https://drive.google.com/... o .mp4"
                        class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors"
                    >
                    <p class="text-[10px] text-gray-500 mt-2">Soporta YouTube, Vimeo, Google Drive, enlaces directos `.mp4` y embeds de Bunny.</p>
                </div>
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-400 mb-2">URL Demo</label>
            <input
                type="url"
                id="service-demo-url"
                value="{{ $service->demo_url ?? '' }}"
                placeholder="https://demo.tusitio.com"
                class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors"
            >
            <p class="text-[10px] text-gray-500 mt-2">Este enlace aparecerá como botón `Ver demo` en la ficha pública del servicio.</p>
        </div>
    </div>
</div>
