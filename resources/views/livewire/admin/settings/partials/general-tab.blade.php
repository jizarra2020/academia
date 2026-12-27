<div class="space-y-6 animate-fade-in max-w-4xl">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2">Identidad del Sitio</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Logo Principal</label>
                <div class="border-2 border-dashed border-dark-border rounded-lg p-6 flex flex-col items-center justify-center text-center bg-dark-bg/30 relative overflow-hidden" id="logo-preview">
                    @php
                        $logoPath = \App\Models\Setting::get('site_logo');
                    @endphp

                    <div class="h-16 flex items-center justify-center mb-2" id="logo-image-container">
                        @if($logoPath)
                            <img src="{{ getAssetUrl($logoPath) }}" class="h-16 object-contain" id="logo-image">
                        @else
                            <ion-icon name="image-outline" class="text-3xl text-gray-500"></ion-icon>
                        @endif
                    </div>

                    <form id="upload-logo-form" class="w-full">
                        @csrf
                        <input type="hidden" name="type" value="site_logo">
                        <label class="cursor-pointer">
                            <span class="text-xs text-gold-400 hover:text-gold-300 underline">Cambiar Logo</span>
                            <input type="file" name="file" accept="image/*" class="hidden" onchange="uploadFile('logo')">
                        </label>
                    </form>

                    <div class="absolute inset-0 bg-dark-bg/80 hidden items-center justify-center z-20" id="logo-loading">
                        <ion-icon name="sync" class="text-2xl text-gold-400 animate-spin"></ion-icon>
                    </div>
                </div>
                <span class="text-xs text-red-500 hidden" id="logo-error"></span>
                <span class="text-xs text-green-500 hidden" id="logo-success">✓ Logo actualizado</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Favicon</label>
                <div class="border-2 border-dashed border-dark-border rounded-lg p-6 flex flex-col items-center justify-center text-center bg-dark-bg/30 relative overflow-hidden" id="favicon-preview">
                    @php
                        $faviconPath = \App\Models\Setting::get('site_favicon');
                    @endphp

                    <div class="h-16 flex items-center justify-center mb-2" id="favicon-image-container">
                        @if($faviconPath)
                            <img src="{{ getAssetUrl($faviconPath) }}" class="w-8 h-8 object-contain" id="favicon-image">
                        @else
                            <div class="w-8 h-8 bg-gold-400 rounded-lg flex items-center justify-center text-black font-bold text-xs">EA</div>
                        @endif
                    </div>

                    <form id="upload-favicon-form" class="w-full">
                        @csrf
                        <input type="hidden" name="type" value="site_favicon">
                        <label class="cursor-pointer">
                            <span class="text-xs text-gold-400 hover:text-gold-300 underline">Cambiar Favicon</span>
                            <input type="file" name="file" accept="image/*" class="hidden" onchange="uploadFile('favicon')">
                        </label>
                    </form>

                    <div class="absolute inset-0 bg-dark-bg/80 hidden items-center justify-center z-20" id="favicon-loading">
                        <ion-icon name="sync" class="text-2xl text-gold-400 animate-spin"></ion-icon>
                    </div>
                </div>
                <span class="text-xs text-red-500 hidden" id="favicon-error"></span>
                <span class="text-xs text-green-500 hidden" id="favicon-success">✓ Favicon actualizado</span>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Imagen para Redes Sociales (Link Preview)</label>
                <div class="border-2 border-dashed border-dark-border rounded-lg p-6 flex flex-col items-center justify-center text-center bg-dark-bg/30 relative overflow-hidden" id="social-preview">
                    @php
                        $socialPath = \App\Models\Setting::get('site_social_image');
                    @endphp

                    <div class="h-32 w-full flex items-center justify-center mb-2" id="social-image-container">
                        @if($socialPath)
                            <img src="{{ getAssetUrl($socialPath) }}" class="h-32 object-contain" id="social-image">
                        @else
                            <div class="text-gray-500 flex flex-col items-center">
                                <ion-icon name="share-social-outline" class="text-3xl mb-1"></ion-icon>
                                <span class="text-xs">Sin imagen</span>
                            </div>
                        @endif
                    </div>

                    <form id="upload-social-form" class="w-full">
                        @csrf
                        <input type="hidden" name="type" value="site_social_image">
                        <label class="cursor-pointer">
                            <span class="text-xs text-gold-400 hover:text-gold-300 underline">Cambiar Imagen Social</span>
                            <input type="file" name="file" accept="image/*" class="hidden" onchange="uploadFile('social')">
                        </label>
                    </form>

                    <div class="absolute inset-0 bg-dark-bg/80 hidden items-center justify-center z-20" id="social-loading">
                        <ion-icon name="sync" class="text-2xl text-gold-400 animate-spin"></ion-icon>
                    </div>
                </div>
                <span class="text-xs text-red-500 hidden" id="social-error"></span>
                <span class="text-xs text-green-500 hidden" id="social-success">✓ Imagen actualizada</span>
            </div>
        </div>

        <script>
            function uploadFile(type) {
                const formId = `upload-${type}-form`;
                const form = document.getElementById(formId);
                const formData = new FormData(form);
                const loadingEl = document.getElementById(`${type}-loading`);
                const errorEl = document.getElementById(`${type}-error`);
                const successEl = document.getElementById(`${type}-success`);
                const imageContainer = document.getElementById(`${type}-image-container`);

                loadingEl.classList.remove('hidden');
                loadingEl.classList.add('flex');
                errorEl.classList.add('hidden');
                successEl.classList.add('hidden');

                fetch('{{ route("admin.upload.settings.file") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || formData.get('_token')
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        loadingEl.classList.add('hidden');
                        loadingEl.classList.remove('flex');

                        if (data.success) {
                            let imgClass = 'h-16 object-contain';

                            if (type === 'favicon') {
                                imgClass = 'w-8 h-8 object-contain';
                            }

                            if (type === 'social') {
                                imgClass = 'h-32 object-contain';
                            }

                            imageContainer.innerHTML = `<img src="${data.url}?t=${Date.now()}" class="${imgClass}" id="${type}-image">`;
                            successEl.classList.remove('hidden');
                            setTimeout(() => successEl.classList.add('hidden'), 3000);
                            form.reset();
                        } else {
                            errorEl.textContent = data.error || 'Error al subir archivo';
                            errorEl.classList.remove('hidden');
                        }
                    })
                    .catch(error => {
                        loadingEl.classList.add('hidden');
                        loadingEl.classList.remove('flex');
                        errorEl.textContent = 'Error al subir archivo: ' + error.message;
                        errorEl.classList.remove('hidden');
                    });
            }
        </script>

        <div class="pt-4 border-t border-dark-border">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre del Sitio</label>
                    <input type="text" wire:model="site_name" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Autor (Meta Author)</label>
                    <input type="text" wire:model="site_author" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Descripción Corta</label>
                <textarea rows="3" wire:model="site_description" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Palabras Clave</label>
                <input type="text" wire:model="site_keywords" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Zona Horaria</label>
                    <select wire:model="timezone" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        <option value="America/La_Paz">America/La_Paz (UTC-04:00)</option>
                        <option value="America/Bogota">America/Bogota (UTC-05:00)</option>
                        <option value="Europe/Madrid">Europe/Madrid (UTC+02:00)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-dark-border mt-4">
            <h4 class="text-sm font-bold text-gray-300 mb-4 flex items-center gap-2">
                <ion-icon name="options-outline" class="text-lg text-gold-400"></ion-icon> Restricciones de Archivos
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Extensiones de Imagen Permitidas</label>
                    <input type="text" wire:model="allowed_image_types" placeholder="jpg,jpeg,png,webp" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 font-mono text-sm">
                    <p class="text-[10px] text-gray-500 mt-1">Separadas por coma. Ej: jpg,png,webp</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Extensiones de Video Permitidas</label>
                    <input type="text" wire:model="allowed_video_types" placeholder="mp4,mov,avi" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 font-mono text-sm">
                    <p class="text-[10px] text-gray-500 mt-1">Separadas por coma. Ej: mp4,mov,avi</p>
                </div>
                <div class="md:col-span-2 mt-2">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Calidad por defecto de YouTube</label>
                    <select wire:model="youtube_default_quality" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        <option value="default">Automático (Predeterminado por YouTube)</option>
                        <option value="1080">1080p (FHD)</option>
                        <option value="720">720p (HD)</option>
                        <option value="480">480p</option>
                        <option value="360">360p</option>
                    </select>
                    <p class="text-[10px] text-gray-500 mt-1">Fuerza a Plyr a solicitar esta calidad inicial al reproducir un video de YouTube (sujeto a disponibilidad).</p>
                </div>
            </div>
        </div>
        <div class="pt-4 border-t border-dark-border mt-4">
            <h4 class="text-sm font-bold text-gray-300 mb-4 flex items-center gap-2">
                <ion-icon name="timer-outline" class="text-lg text-gold-400"></ion-icon> Tareas Programadas (Cron Jobs)
            </h4>
            <div class="bg-dark-bg/50 border border-dark-border rounded-lg p-4">
                <p class="text-xs text-gray-400 mb-3">
                    Para que las tareas en segundo plano (como publicación programada y el envío de correos) funcionen correctamente, debes configurar la siguiente tarea Cron en tu servidor (ej. cPanel). Debe ejecutarse <strong>cada minuto (* * * * *)</strong>.
                </p>
                
                <div class="relative">
                    <pre class="bg-black/50 border border-dark-border rounded-lg p-3 pr-10 text-gold-400 font-mono text-xs overflow-x-auto whitespace-nowrap">{{ str_replace(['sbin/php-fpm', 'php-cgi'], 'bin/php', PHP_BINARY) }} {{ base_path('artisan') }} schedule:run</pre>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ addslashes(str_replace(['sbin/php-fpm', 'php-cgi'], 'bin/php', PHP_BINARY)) }} {{ addslashes(base_path('artisan')) }} schedule:run').then(() => { const el = document.getElementById('cron-copy-msg'); el.classList.remove('hidden'); setTimeout(() => el.classList.add('hidden'), 2000); })" class="absolute top-2 right-2 bg-dark-card hover:bg-gray-800 border border-dark-border rounded p-1.5 text-gray-400 hover:text-white transition-colors" title="Copiar al portapapeles">
                        <ion-icon name="copy-outline"></ion-icon>
                    </button>
                </div>
                <div id="cron-copy-msg" class="hidden text-xs text-green-500 mt-2 text-right">✓ Comando copiado al portapapeles</div>
                
                <p class="text-[10px] text-green-400 mt-3 font-medium">
                    ✓ Este comando está generado dinámicamente con la ruta de tu proyecto. Cópialo y pégalo en el campo "Comando" de tu cPanel.
                </p>
                <p class="text-[10px] text-yellow-500 mt-1 font-medium">
                    <ion-icon name="warning-outline"></ion-icon> <strong>Nota importante:</strong> Asegúrate de que la ruta de PHP apunte a la versión <strong>CLI</strong> (por ejemplo: /usr/bin/php o /usr/bin/php84) y NO a la versión web (php-fpm).
                </p>
            </div>
        </div>
    </div>
</div>
