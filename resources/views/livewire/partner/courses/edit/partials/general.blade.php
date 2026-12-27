        <div id="view-general" class="max-w-4xl mx-auto space-y-8 animate-fade-in" x-show="activeTab === 'general'" wire:ignore.self>
            <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
                <h2 class="text-xl font-bold text-white mb-6">Información Básica</h2>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Título del Curso</label>
                        <input type="text" wire:model.blur="title" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">URL personalizada</label>
                        <div class="flex items-center rounded-lg border border-dark-border bg-dark-input focus-within:border-gold-400 transition-colors overflow-hidden">
                            <span class="px-4 py-3 text-sm text-gray-500 border-r border-dark-border whitespace-nowrap">{{ url('/cursos') }}/</span>
                            <input
                                type="text"
                                wire:model.blur="slug"
                                class="w-full bg-transparent px-4 py-3 text-white focus:outline-none {{ $course->slug_locked_at ? 'cursor-not-allowed opacity-60' : '' }}"
                                placeholder="mi-curso-de-ia"
                                {{ $course->slug_locked_at ? 'disabled' : '' }}
                            >
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Subtítulo / Promesa</label>
                        <input type="text" wire:model.blur="subtitle" placeholder="Ej: Aprende a dominar LLMs..." class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Categoría del Curso</label>
                        <select wire:model="category_id" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors cursor-pointer appearance-none">
                            <option value="">Selecciona una categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @if($category->children->count() > 0)
                                    @foreach($category->children as $child)
                                        <option value="{{ $child->id }}">    ↳ {{ $child->name }}</option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                    </div>
                    
                    <div wire:ignore>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Descripción Detallada</label>
                        <div class="bg-dark-input border border-dark-border rounded-lg overflow-hidden flex flex-col" x-data="richEditor(@js($course->description), 'description')">
                            <div class="bg-dark-hover/30 p-2 border-b border-dark-border flex flex-wrap gap-1 text-gray-400 text-sm">
                                <button type="button" @click="format('bold')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><span class="font-bold text-lg">B</span></button>
                                <button type="button" @click="format('italic')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><ion-icon name="text"></ion-icon></button>
                                <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                                <button type="button" @click="format('formatBlock', 'h2')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded font-bold">H2</button>
                                <button type="button" @click="format('insertUnorderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><ion-icon name="list"></ion-icon></button>
                                <button type="button" @click="format('insertOrderedList')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><ion-icon name="list-circle"></ion-icon></button>
                                <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                                <button type="button" @click="addLink()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><ion-icon name="link"></ion-icon></button>
                                <button type="button" @click="format('undo')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded"><ion-icon name="arrow-undo"></ion-icon></button>
                            </div>
                            <div x-ref="editor" @input="update" class="rich-editor-content w-full bg-transparent p-4 text-white focus:outline-none overflow-y-auto" contenteditable="true"></div>
                        </div>
                    </div>

                    
                    <div class="border-t border-dark-border pt-6">
                        <label class="block text-sm font-medium text-gray-400 mb-3">Lo que aprenderán tus alumnos</label>
                        <div class="space-y-3">
                            @foreach($learning_points as $index => $point)
                            <div class="flex gap-2 group" wire:key="lp-{{ $point['id'] ?? $index }}">
                                <div class="flex items-center justify-center w-8 text-gold-400"><ion-icon name="checkmark-circle"></ion-icon></div>
                                <input type="text" wire:model.blur="learning_points.{{ $index }}.value" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                <button type="button" wire:click="removeLearningPoint({{ $index }})" class="p-2 text-gray-500 hover:text-red-500"><ion-icon name="trash"></ion-icon></button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" wire:click="addLearningPoint" class="mt-3 text-sm font-bold text-gold-400 flex items-center gap-2 hover:bg-gold-400/10 px-2 py-1 rounded">
                            <ion-icon name="add-circle"></ion-icon> Agregar punto de aprendizaje
                        </button>
                    </div>

                    <div class="border-t border-dark-border pt-6">
                        <label class="block text-sm font-medium text-gray-400 mb-3">Preguntas Frecuentes (FAQ)</label>
                        <div class="space-y-4">
                            @foreach($faqs as $index => $faq)
                            <div class="bg-dark-panel p-4 rounded-lg border border-dark-border relative group" wire:key="faq-{{ $faq['id'] ?? $index }}">
                                <button type="button" wire:click="removeFaq({{ $index }})" class="absolute top-2 right-2 text-gray-500 hover:text-red-500"><ion-icon name="trash"></ion-icon></button>
                                <div class="mb-3">
                                    <label class="text-xs text-gold-400 font-bold uppercase mb-1 block">Pregunta</label>
                                    <input type="text" wire:model.blur="faqs.{{ $index }}.question" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400">
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500 font-bold uppercase mb-1 block">Respuesta</label>
                                    <textarea wire:model.blur="faqs.{{ $index }}.answer" rows="2" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 resize-none text-sm"></textarea>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" wire:click="addFaq" class="mt-3 text-sm font-bold text-gold-400 flex items-center gap-2 hover:bg-gold-400/10 px-2 py-1 rounded">
                            <ion-icon name="add-circle"></ion-icon> Agregar Pregunta Frecuente
                        </button>
                    </div>

                    <div class="border-t border-dark-border pt-6">
                        <h3 class="text-lg font-bold text-white mb-4">Detalles del Curso</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Duración</label>
                                <input type="text" wire:model.blur="duration" placeholder="Ej: 10 horas de contenido" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Nivel</label>
                                <select wire:model="level" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                                    <option value="beginner">Principiante</option>
                                    <option value="intermediate">Intermedio</option>
                                    <option value="advanced">Avanzado</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Idioma</label>
                                <input type="text" wire:model.blur="language" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-dark-border pt-6">
                        <label class="block text-sm font-medium text-gray-400 mb-3">Requisitos Previos</label>
                        <div class="space-y-3">
                            @foreach($requirements as $index => $req)
                            <div class="flex gap-2 group" wire:key="req-{{ $req['id'] ?? $index }}">
                                <div class="flex items-center justify-center w-8 text-purple-400"><ion-icon name="alert-circle"></ion-icon></div>
                                <input type="text" wire:model.blur="requirements.{{ $index }}.value" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                <button type="button" wire:click="removeRequirement({{ $index }})" class="p-2 text-gray-500 hover:text-red-500"><ion-icon name="trash"></ion-icon></button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" wire:click="addRequirement" class="mt-3 text-sm font-bold text-purple-400 flex items-center gap-2 hover:bg-purple-400/10 px-2 py-1 rounded">
                            <ion-icon name="add-circle"></ion-icon> Agregar requisito
                        </button>
                    </div>

                    <div class="border-t border-dark-border pt-6">
                        <label class="block text-sm font-medium text-gray-400 mb-3">¿Qué incluye el curso?</label>
                        <div class="space-y-3">
                            @foreach($includes as $index => $inc)
                            <div class="flex gap-2 group" wire:key="inc-{{ $inc['id'] ?? $index }}">
                                <div class="flex items-center justify-center w-8 text-green-400"><ion-icon name="gift"></ion-icon></div>
                                <input type="text" wire:model.blur="includes.{{ $index }}.value" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                <button type="button" wire:click="removeInclude({{ $index }})" class="p-2 text-gray-500 hover:text-red-500"><ion-icon name="trash"></ion-icon></button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" wire:click="addInclude" class="mt-3 text-sm font-bold text-green-400 flex items-center gap-2 hover:bg-green-400/10 px-2 py-1 rounded">
                            <ion-icon name="add-circle"></ion-icon> Agregar elemento
                        </button>
                    </div>

                    <div class="border-t border-dark-border pt-6">
                        <h3 class="text-lg font-bold text-white mb-4">Opciones Adicionales</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-dark-panel rounded-lg border border-dark-border">
                                <div>
                                    <label class="font-semibold text-white">Certificado de Finalización</label>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="has_certificate" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-400"></div>
                                </label>
                            </div>
                            <div class="p-4 bg-dark-panel rounded-lg border border-dark-border">
                                <label class="font-semibold text-white block mb-2">Comunidad Privada (Opcional)</label>
                                <input type="text" wire:model.blur="community_link" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8 flex flex-col md:flex-row gap-8" wire:ignore>
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-white mb-2">Portada del Curso</h2>
                    <label id="thumbnail-label" class="border-2 border-dashed border-dark-border rounded-xl aspect-video bg-dark-bg flex flex-col items-center justify-center text-gray-500 hover:border-gold-400 hover:text-gold-400 cursor-pointer transition-colors relative overflow-hidden group">
                        <img id="thumbnail-preview" src="{{ $course->thumbnail_url ?: '' }}" class="absolute inset-0 w-full h-full object-cover {{ $course->thumbnail_url ? 'opacity-50' : 'hidden' }} group-hover:opacity-20 transition-all">
                        <div id="thumbnail-upload-content" class="z-10 flex flex-col items-center">
                            <ion-icon name="cloud-upload" class="text-3xl mb-2"></ion-icon>
                            <span class="text-sm font-bold">{{ $course->thumbnail_url ? 'Cambiar Portada' : 'Subir Portada' }}</span>
                        </div>
                        <div id="thumbnail-progress" class="z-10 hidden flex flex-col items-center">
                            <ion-icon name="sync" class="text-3xl mb-2 animate-spin text-gold-400"></ion-icon>
                            <span class="text-sm font-bold text-gold-400">Subiendo...</span>
                        </div>
                        <input type="file" id="thumbnail-input" accept="image/*" class="hidden">
                    </label>
                </div>

                <div class="flex-1">
                    <h2 class="text-xl font-bold text-white mb-2">Video de Promoción</h2>
                    <div class="flex gap-2 mb-4 border-b border-dark-border">
                        <button type="button" onclick="toggleVideoSource('upload')" id="btn-vid-upload" class="pb-2 text-sm font-bold text-gold-400 border-b-2 border-gold-400 transition-colors">Subir Archivo</button>
                        <button type="button" onclick="toggleVideoSource('url')" id="btn-vid-url" class="pb-2 text-sm font-bold text-gray-500 hover:text-white transition-colors">URL Externa</button>
                    </div>
                    <div id="video-source-upload" class="space-y-4">
                        @if($course->promo_video_url && $course->promo_video_path)
                        <div id="video-uploaded-info" class="flex items-center gap-3 p-3 rounded-lg border border-gold-400/30 bg-gold-400/5">
                            <ion-icon name="videocam" class="text-gold-400 text-xl"></ion-icon>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-white truncate">Video Promocional</p>
                            </div>
                            <button type="button" onclick="deletePromoVideo()" class="text-gray-400 hover:text-red-500"><ion-icon name="trash"></ion-icon></button>
                        </div>
                        @endif
                        <div id="video-progress-container" class="hidden">
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-gold-400">Subiendo video...</span>
                                <span class="text-sm font-medium text-gold-400" id="video-progress-text">0%</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-2.5">
                                <div class="bg-gold-400 h-2.5 rounded-full transition-all" id="video-progress-bar" style="width: 0%"></div>
                            </div>
                        </div>
                        <label class="w-full py-3 rounded-lg border border-dashed border-dark-border text-gray-400 text-sm font-bold hover:bg-dark-hover hover:text-white transition-all cursor-pointer flex items-center justify-center gap-2">
                            <ion-icon name="cloud-upload"></ion-icon>
                            <span>+ Subir Nuevo Video</span>
                            <input type="file" id="video-input" accept="video/mp4,video/mov,video/avi,video/*" class="hidden">
                        </label>
                    </div>
                    <div id="video-source-url" class="space-y-4 hidden">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-2">URL del Video (YouTube, Vimeo, etc.)</label>
                            <div class="flex gap-2">
                                <input type="text" x-data x-on:input="@this.set('promo_video_url', $event.target.value)" value="{{ $course->promo_video_url }}" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
