{{-- ─── Partner Verification Modal ───────────────────────────────────── --}}
@if($showVerificationModal && $this->verificationUser)
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 text-left"
     x-data x-show="true" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100">
    <div class="w-full max-w-3xl bg-dark-card border border-dark-border rounded-xl shadow-2xl flex flex-col max-h-[90vh]"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="scale-95 opacity-0"
         x-transition:enter-end="scale-100 opacity-100">

        <div class="flex items-center justify-between p-6 border-b border-dark-border">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="shield-checkmark" class="text-orange-400"></ion-icon>
                Revisión de Verificación
            </h2>
            <button wire:click="closeVerificationModal" type="button" class="text-gray-500 hover:text-white transition-colors">
                <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
            </button>
        </div>

        <div class="p-6 overflow-y-auto space-y-6">
            @php $vUser = $this->verificationUser; @endphp
            <div class="flex items-center gap-4 p-4 bg-dark-bg rounded-lg border border-dark-border">
                <img src="{{ $vUser->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($vUser->name).'&background=334155&color=fff' }}"
                     class="w-12 h-12 rounded-full object-cover bg-gray-700">
                <div>
                    <h3 class="font-bold text-white text-lg">{{ $vUser->name }} {{ $vUser->surname }}</h3>
                    <p class="text-gray-400 text-sm">{{ $vUser->email }}</p>
                </div>
            </div>

            @if($vUser->partnerProfile)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <p class="text-xs font-bold text-gray-500 uppercase">Documento (Anverso)</p>
                    <div class="aspect-video bg-black/50 rounded-lg border border-dark-border overflow-hidden relative group">
                        @if($vUser->partnerProfile->verification_doc_front)
                            <img src="{{ \App\Models\Setting::get('bunny_active') ? rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/').'/'.ltrim($vUser->partnerProfile->verification_doc_front, '/') : Storage::url($vUser->partnerProfile->verification_doc_front) }}"
                                 class="w-full h-full object-contain cursor-pointer" onclick="window.open(this.src, '_blank')">
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                <span class="text-white text-xs font-bold"><ion-icon wire:ignore name="expand"></ion-icon> Click para ampliar</span>
                            </div>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-600 text-sm">Sin documento</div>
                        @endif
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="text-xs font-bold text-gray-500 uppercase">Documento (Reverso)</p>
                    <div class="aspect-video bg-black/50 rounded-lg border border-dark-border overflow-hidden relative group">
                        @if($vUser->partnerProfile->verification_doc_back)
                            <img src="{{ \App\Models\Setting::get('bunny_active') ? rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/').'/'.ltrim($vUser->partnerProfile->verification_doc_back, '/') : Storage::url($vUser->partnerProfile->verification_doc_back) }}"
                                 class="w-full h-full object-contain cursor-pointer" onclick="window.open(this.src, '_blank')">
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                <span class="text-white text-xs font-bold"><ion-icon wire:ignore name="expand"></ion-icon> Click para ampliar</span>
                            </div>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-600 text-sm">Sin documento</div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            @if($showRejectionForm)
            <div class="space-y-2">
                <label class="block text-sm font-bold text-red-400">Motivo del Rechazo</label>
                <textarea wire:model="rejectionComment" rows="3"
                    class="w-full bg-dark-bg border border-red-500/30 rounded-lg p-3 text-white focus:outline-none focus:border-red-500"
                    placeholder="Explica por qué se rechaza la solicitud..."></textarea>
                @error('rejectionComment') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            @endif
        </div>

        <div class="p-6 border-t border-dark-border flex justify-end gap-3 bg-dark-card rounded-b-xl">
            @if(! $showRejectionForm)
            <button wire:click="showRejectionForm" type="button"
                class="px-5 py-2.5 text-sm font-bold bg-dark-bg border border-dark-border text-red-500 hover:bg-red-500/10 hover:border-red-500 rounded-lg transition-all">
                Rechazar Solicitud
            </button>
            <button wire:click="approveVerification" wire:loading.attr="disabled" type="button"
                class="px-5 py-2.5 text-sm font-bold bg-green-500 text-black rounded-lg hover:bg-green-600 shadow-lg shadow-green-500/20 transition-all">
                <span wire:loading.remove wire:target="approveVerification">Aprobar Verificación</span>
                <span wire:loading wire:target="approveVerification">Aprobando...</span>
            </button>
            @else
            <button wire:click="cancelRejection" type="button" class="px-5 py-2.5 text-sm font-bold text-gray-400 hover:text-white transition-colors">
                Cancelar
            </button>
            <button wire:click="confirmRejection" wire:loading.attr="disabled" type="button"
                class="px-5 py-2.5 text-sm font-bold bg-red-500 text-white rounded-lg hover:bg-red-600 shadow-lg shadow-red-500/20 transition-all">
                <span wire:loading.remove wire:target="confirmRejection">Confirmar Rechazo</span>
                <span wire:loading wire:target="confirmRejection">Procesando...</span>
            </button>
            @endif
        </div>
    </div>
</div>
@endif
