<div x-data="{
    activeTab: @entangle('activeTab'),
    showSubmitModal: false,
    showToastMessage: false,
    toastMessage: 'Cambios guardados',
    init() {
        window.addEventListener('notify', event => {
            this.toastMessage = event.detail.message || event.detail[0]?.message;
            this.showToastMessage = true;
            setTimeout(() => this.showToastMessage = false, 3000);
        });
        @if(session('success'))
            this.toastMessage = '{{ session('success') }}';
            this.showToastMessage = true;
            setTimeout(() => this.showToastMessage = false, 3000);
        @endif
    }
}" class="flex h-screen w-full bg-dark-bg overflow-hidden">
    @php
        $user = auth()->user();
        $favicon = \App\Models\Setting::get('site_favicon');
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
        $faviconUrl = $favicon
            ? ($bunnyActive && $pullZone ? $pullZone . '/' . ltrim($favicon, '/') : asset('storage/' . $favicon))
            : asset('assets/images/favicon.png');
    @endphp
@php
        $user = auth()->user();
    @endphp
    <aside id="sidebar-mini" class="w-20 bg-dark-bg border-r border-dark-border flex flex-col items-center py-6 z-20 hidden md:flex">
        <a href="{{ route('partner.dashboard') }}" class="w-10 h-10 bg-black rounded-xl flex items-center justify-center text-black font-bold text-xl mb-8 hover:scale-110 transition-transform overflow-hidden border border-dark-border">
            <img src="{{ $faviconUrl }}" alt="{{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}" class="w-full h-full object-cover">
        </a>
        <nav class="flex-1 space-y-4 w-full flex flex-col items-center">
            <a href="{{ route('partner.resources.index') }}" class="w-10 h-10 rounded-lg flex items-center justify-center text-gold-400 bg-gold-400/10 transition-colors" title="Volver a mis recursos">
                <ion-icon wire:ignore name="arrow-back" class="text-xl"></ion-icon>
            </a>
            <div class="w-8 h-px bg-dark-border my-2"></div>
            <button @click="activeTab = 'general'" id="tab-general" :class="activeTab === 'general' ? 'bg-gold-400 text-black' : 'text-gray-500 hover:bg-dark-hover hover:text-white'" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all relative">
                <ion-icon wire:ignore name="settings-outline" class="text-xl"></ion-icon>
            </button>
            <button @click="activeTab = 'files'" id="tab-files" :class="activeTab === 'files' ? 'bg-gold-400 text-black' : 'text-gray-500 hover:bg-dark-hover hover:text-white'" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all">
                <ion-icon wire:ignore name="cloud-upload-outline" class="text-xl"></ion-icon>
            </button>
            <button @click="activeTab = 'details'" id="tab-details" :class="activeTab === 'details' ? 'bg-gold-400 text-black' : 'text-gray-500 hover:bg-dark-hover hover:text-white'" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all">
                <ion-icon wire:ignore name="list-outline" class="text-xl"></ion-icon>
            </button>
             <button @click="activeTab = 'pricing'" id="tab-pricing" :class="activeTab === 'pricing' ? 'bg-gold-400 text-black' : 'text-gray-500 hover:bg-dark-hover hover:text-white'" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all">
                <ion-icon wire:ignore name="pricetag-outline" class="text-xl"></ion-icon>
            </button>
        </nav>
        <button class="w-10 h-10 rounded-full overflow-hidden border border-gray-600 mt-auto">
             <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
        </button>
    </aside>
    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-dark-bg">
        <header class="h-16 bg-dark-bg border-b border-dark-border flex items-center justify-between px-6 z-10">
            <div class="flex items-center gap-4">
                <a href="{{ route('partner.resources.index') }}" class="md:hidden text-gray-400"><ion-icon wire:ignore name="arrow-back"></ion-icon></a>
                <div>
                    <h1 class="text-lg font-bold text-white flex items-center gap-2">
                        {{ $resource->title }}
                        @php
                            $statusColors = ['draft' => 'yellow', 'pending' => 'blue', 'active' => 'green', 'rejected' => 'red', 'hidden' => 'gray'];
                            $statusColor = $statusColors[$resource->status] ?? 'gray';
                        @endphp
                        <span class="px-2 py-0.5 rounded text-[10px] bg-{{ $statusColor }}-500/20 text-{{ $statusColor }}-500 font-bold border border-{{ $statusColor }}-500/30 uppercase">{{ $resource->status_label }}</span>
                    </h1>
                    <p class="text-xs text-gray-500">Última actualización: {{ $resource->updated_at->diffForHumans() }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($resource->status === 'active')
                    <a id="resource-preview-link" href="{{ route('resources.show', $resource->slug) }}" target="_blank" class="px-4 py-2 text-xs font-bold text-gray-400 hover:text-white bg-dark-card border border-dark-border rounded-lg transition-colors hidden sm:flex items-center gap-2">
                        <ion-icon wire:ignore name="eye-outline"></ion-icon> Ver en Tienda
                    </a>
                @endif
                <button form="resource-form" type="submit" class="px-4 py-2 text-xs font-bold text-gray-400 hover:text-white bg-dark-card border border-dark-border rounded-lg transition-colors hidden sm:flex items-center gap-2">
                    <span wire:loading.remove wire:target="save"><ion-icon wire:ignore name="save-outline"></ion-icon> Guardar</span>
                    <span wire:loading wire:target="save"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Guardando...</span>
                </button>
                @if($resource->status !== 'pending')
                    <button type="button" @click="showSubmitModal = true" class="px-5 py-2 text-xs font-bold text-black bg-gold-400 hover:bg-gold-500 rounded-lg shadow-lg shadow-gold-400/20 transition-all flex items-center gap-2">
                        @if(auth()->user()->auto_publish)

                            @if($resource->status === 'draft')
                                <ion-icon wire:ignore name="rocket-outline"></ion-icon> Publicar Ahora
                            @elseif($resource->status === 'rejected')
                                <ion-icon wire:ignore name="refresh-outline"></ion-icon> Volver a Publicar
                            @elseif($resource->status === 'active')
                                <ion-icon wire:ignore name="create-outline"></ion-icon> Publicar Actualización
                            @else
                                <ion-icon wire:ignore name="rocket-outline"></ion-icon> Publicar
                            @endif
                        @else

                            @if($resource->status === 'draft')
                                <ion-icon wire:ignore name="send-outline"></ion-icon> Enviar a Revisión
                            @elseif($resource->status === 'rejected')
                                <ion-icon wire:ignore name="refresh-outline"></ion-icon> Volver a Enviar
                            @elseif($resource->status === 'active')
                                <ion-icon wire:ignore name="create-outline"></ion-icon> Enviar Actualización
                            @else
                                <ion-icon wire:ignore name="send-outline"></ion-icon> Enviar a Revisión
                            @endif
                        @endif
                    </button>
                @else
                    <span class="px-5 py-2 text-xs font-bold text-blue-400 bg-blue-500/10 border border-blue-500/20 rounded-lg flex items-center gap-2">
                        <ion-icon wire:ignore name="time-outline"></ion-icon> En revisión
                    </span>
                @endif
            </div>
        </header>


        <div class="md:hidden flex items-center justify-between border-b border-dark-border bg-dark-card px-4 py-2 overflow-x-auto">
            <button @click="activeTab = 'general'" :class="activeTab === 'general' ? 'text-gold-400 border-gold-400' : 'text-gray-400 border-transparent'" class="mobile-tab px-4 py-2 text-sm font-medium border-b-2 hover:text-white whitespace-nowrap">General</button>
            <button @click="activeTab = 'files'" :class="activeTab === 'files' ? 'text-gold-400 border-gold-400' : 'text-gray-400 border-transparent'" class="mobile-tab px-4 py-2 text-sm font-medium border-b-2 hover:text-white whitespace-nowrap">Archivos</button>
            <button @click="activeTab = 'details'" :class="activeTab === 'details' ? 'text-gold-400 border-gold-400' : 'text-gray-400 border-transparent'" class="mobile-tab px-4 py-2 text-sm font-medium border-b-2 hover:text-white whitespace-nowrap">Detalles</button>
            <button @click="activeTab = 'pricing'" :class="activeTab === 'pricing' ? 'text-gold-400 border-gold-400' : 'text-gray-400 border-transparent'" class="mobile-tab px-4 py-2 text-sm font-medium border-b-2 hover:text-white whitespace-nowrap">Precios</button>
        </div>

        @if ($errors->any())
        <div class="mx-6 mt-6 bg-red-500/10 border border-red-500/20 text-red-500 px-6 py-4 rounded-lg shadow-xl animate-fade-in-down flex justify-between items-start">
             <div>
                 <div class="font-bold mb-2 flex items-center gap-2"><ion-icon wire:ignore name="alert-circle"></ion-icon> Por favor corrige los siguientes errores:</div>
                 <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                 </ul>
             </div>
             <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-white"><ion-icon wire:ignore name="close"></ion-icon></button>
        </div>
        @endif

        <form wire:submit.prevent="save" id="resource-form" class="flex-1 overflow-y-auto overflow-x-hidden p-6">
            <div class="w-full">
                @include('livewire.partner.resources.partials.general')
                @include('livewire.partner.resources.partials.files')
                @include('livewire.partner.resources.partials.details')
                @include('livewire.partner.resources.partials.pricing')
            </div>
        </form>
    </div>
    <div id="toast" :class="showToastMessage ? 'translate-y-0 opacity-100' : 'translate-y-20 opacity-0'" class="fixed bottom-6 right-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl transform transition-all duration-300 flex items-center gap-3 z-50">
        <ion-icon wire:ignore name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
        <span class="font-bold text-sm" x-text="toastMessage"></span>
    </div>


    <div id="modal-submit" x-show="showSubmitModal" class="fixed inset-0 z-[60]" style="display: none;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showSubmitModal = false"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="text-xl font-bold text-white">
                        @if(auth()->user()->auto_publish)

                            @if($resource->status === 'draft')
                                {{ $resource->parent_id ? 'Publicar Actualización' : 'Publicar Recurso' }}
                            @elseif($resource->status === 'rejected')
                                Volver a Publicar
                            @elseif($resource->status === 'active')
                                Publicar Actualización
                            @else
                                Publicar Recurso
                            @endif
                        @else

                            @if($resource->status === 'draft')
                                {{ $resource->parent_id ? 'Enviar Actualización' : 'Enviar a Revisión' }}
                            @elseif($resource->status === 'rejected')
                                Volver a Enviar para Revisión
                            @elseif($resource->status === 'active')
                                Enviar Actualización
                            @else
                                Enviar a Revisión
                            @endif
                        @endif
                    </h3>
                    <p class="text-xs text-gray-500">
                        @if(auth()->user()->auto_publish)
                            Tu recurso se publicará inmediatamente
                        @else
                            Tu recurso será revisado por un administrador
                        @endif
                    </p>
                </div>
                <button type="button" @click="showSubmitModal = false" class="text-gray-400 hover:text-white">
                    <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
                </button>
            </div>

            @if($resource->admin_notes && $resource->status === 'rejected')
            <div class="bg-red-500/10 border border-red-500/20 rounded-lg p-3 mb-4">
                <p class="text-xs text-red-400 font-bold mb-1">Motivo del rechazo:</p>
                <p class="text-sm text-red-300">{{ $resource->admin_notes }}</p>
            </div>
            @endif

            <form id="submit-form">
                @if(!auth()->user()->auto_publish)
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Comentarios para el revisor (opcional)</label>
                    <textarea id="partner-notes" name="partner_notes" rows="3"
                        class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 resize-none"
                        placeholder="Ej: He corregido los errores mencionados..."></textarea>
                    <p class="text-[10px] text-gray-500 mt-1">Puedes agregar información adicional que ayude al revisor</p>
                </div>
                @else
                <div class="mb-4 p-4 bg-green-500/10 border border-green-500/20 rounded-lg">
                    <p class="text-sm text-green-400 flex items-center gap-2">
                        <ion-icon wire:ignore name="checkmark-circle"></ion-icon>
                        Tu recurso se publicará inmediatamente al confirmar.
                    </p>
                </div>
                <input type="hidden" id="partner-notes" value="">
                @endif
                <div class="flex gap-3">
                    <button type="button" @click="showSubmitModal = false" class="flex-1 px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                        Cancelar
                    </button>
                    <button wire:click="save('{{ auth()->user()->auto_publish ? 'publish_now' : 'submit_for_review' }}')" wire:loading.attr="disabled" wire:target="save" @click="showSubmitModal = false" type="button" class="flex-1 px-4 py-2.5 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors flex items-center justify-center gap-2">
                        <span wire:loading wire:target="save" class="animate-spin"><ion-icon wire:ignore name="sync"></ion-icon></span>
                        <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                            @if(auth()->user()->auto_publish)
                                <ion-icon wire:ignore name="rocket"></ion-icon>
                                <span>Publicar</span>
                            @else
                                <ion-icon wire:ignore name="send"></ion-icon>
                                <span>Enviar</span>
                            @endif
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>

    </script>
</div>