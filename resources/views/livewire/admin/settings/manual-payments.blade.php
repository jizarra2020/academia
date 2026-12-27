@php
    if (!function_exists('getAssetUrl')) {
        function getAssetUrl($path) {
            if (!$path) return null;
            $bunnyActive = \App\Models\Setting::get('bunny_active');
            if ($bunnyActive) {
                $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
                if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
                return $pullZone . '/' . ltrim($path, '/');
            }
            return \Illuminate\Support\Facades\Storage::url($path);
        }
    }
@endphp
<div class="space-y-6 animate-fade-in max-w-6xl mx-auto">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <div class="flex justify-between items-center border-b border-gray-700 pb-2 mb-4">
            <h3 class="text-lg font-bold text-white">Métodos de Pago Manuales</h3>
            <button type="button" wire:click="openModal" class="bg-gold-400 hover:bg-gold-500 text-black text-xs font-bold py-1.5 px-3 rounded flex items-center gap-1 transition-colors shadow-lg shadow-gold-400/20">
                <ion-icon name="add-outline"></ion-icon> Añadir Método
            </button>
        </div>

        <p class="text-xs text-gray-400 mb-6">
            Configura métodos de pago manuales como transferencias bancarias, Zelle, Pago Móvil o pagos QR (ej. Binance Pay). Los usuarios deberán subir su comprobante tras realizar el pago.
        </p>

        @if (session()->has('message'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-6 flex items-center gap-2 animate-fade-in">
                <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                {{ session('message') }}
            </div>
        @endif


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($methods as $method)
                <div class="bg-dark-bg border border-dark-border rounded-lg p-4 flex flex-col justify-between {{ $method->is_active ? 'hover:border-gold-400/50' : 'opacity-50' }} transition-colors">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-dark-card rounded-lg flex items-center justify-center border border-dark-border overflow-hidden">
                                @if($method->logo_path)
                                    <img src="{{ getAssetUrl($method->logo_path) }}" alt="Logo" class="w-full h-full object-contain p-1">
                                @else
                                    <ion-icon name="wallet-outline" class="text-2xl text-gold-400"></ion-icon>
                                @endif
                            </div>
                            <div>
                                <h5 class="text-sm font-bold text-white">{{ $method->name }}</h5>
                                @if($method->currency)
                                    <span class="inline-block px-2 py-0.5 mt-1 bg-green-500/10 text-green-400 border border-green-500/20 rounded text-[10px] uppercase font-bold">{{ $method->currency }}</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 mt-1 bg-gray-500/10 text-gray-400 border border-gray-500/20 rounded text-[10px] uppercase font-bold">Cualquier Moneda</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" wire:click="toggleActive({{ $method->id }})" class="{{ $method->is_active ? 'text-green-500' : 'text-gray-500' }} hover:text-white transition-colors" title="{{ $method->is_active ? 'Desactivar' : 'Activar' }}">
                                <ion-icon name="power-outline" class="text-lg"></ion-icon>
                            </button>
                            <button type="button" wire:click="edit({{ $method->id }})" class="text-gray-400 hover:text-gold-400 transition-colors">
                                <ion-icon name="create-outline" class="text-lg"></ion-icon>
                            </button>
                            <button type="button" wire:click="delete({{ $method->id }})" wire:confirm="¿Estás seguro de eliminar este método de pago?" class="text-gray-400 hover:text-red-500 transition-colors">
                                <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                            </button>
                        </div>
                    </div>
                    <div class="space-y-1">
                        @if($method->beneficiary)
                            <p class="text-xs text-gray-400"><span class="font-bold text-gray-300">Beneficiario:</span> {{ $method->beneficiary }}</p>
                        @endif
                        <p class="text-xs text-gray-400">
                            <span class="font-bold text-gray-300">Comisión:</span>
                            @if($method->commission_type === 'none')
                                Ninguna
                            @elseif($method->commission_type === 'fixed')
                                {{ number_format($method->commission_value, 2) }} (Fija)
                            @elseif($method->commission_type === 'percentage')
                                {{ number_format($method->commission_value, 2) }}%
                            @endif
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-gray-500 bg-dark-bg/50 border border-dashed border-dark-border rounded-lg">
                    <ion-icon name="wallet-outline" class="text-4xl mb-2 opacity-50"></ion-icon>
                    <p class="text-sm">No hay métodos de pago manuales configurados.</p>
                </div>
            @endforelse
        </div>

    </div>


    @if($isModalOpen)
    <div class="fixed inset-0 z-[100] bg-black/80 backdrop-blur-sm flex items-center justify-center overflow-y-auto animate-fade-in py-10">
        <div class="bg-dark-card border border-dark-border rounded-xl w-full max-w-2xl relative shadow-2xl my-auto mx-4" @click.outside="$wire.closeModal()">


            <div class="flex justify-between items-center p-5 border-b border-gray-700">
                <h4 class="text-md font-bold text-white flex items-center gap-2">
                    <ion-icon name="wallet-outline" class="text-gold-400"></ion-icon>
                    {{ $editId ? 'Editar Método de Pago' : 'Crear Método de Pago' }}
                </h4>
                <button type="button" wire:click="closeModal" class="text-gray-400 hover:text-white transition-colors">
                    <ion-icon name="close-outline" class="text-2xl"></ion-icon>
                </button>
            </div>


            <div class="p-5 max-h-[70vh] overflow-y-auto custom-scrollbar">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre de la Pasarela/Método</label>
                            <input type="text" wire:model="name" placeholder="Ej. Binance Pay, Banco de Crédito, Zelle" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                            @error('name') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre del Beneficiario</label>
                            <input type="text" wire:model="beneficiary" placeholder="Ej. Juan Pérez" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                            @error('beneficiary') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Moneda Disponible (ISO)</label>
                            <input type="text" wire:model="currency" placeholder="Ej. USD, EUR, COP" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 uppercase">
                            <p class="text-[10px] text-gray-500 mt-1">Déjalo en blanco si está disponible para cualquier moneda.</p>
                            @error('currency') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tipo de Comisión</label>
                                <select wire:model="commission_type" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                    <option value="none">Ninguna</option>
                                    <option value="fixed">Fija</option>
                                    <option value="percentage">Porcentaje (%)</option>
                                </select>
                                @error('commission_type') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Valor Comisión</label>
                                <input type="number" step="0.01" wire:model="commission_value" placeholder="Ej. 1.50" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                @error('commission_value') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>


                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Logo del Método (Opcional)</label>
                            <label class="border-2 border-dashed border-dark-border rounded-lg p-4 flex flex-col items-center justify-center text-center bg-dark-bg/30 relative h-24 hover:border-gold-400 transition-colors cursor-pointer group">
                                @if ($logo)
                                    <img src="{{ $logo->temporaryUrl() }}" class="h-16 object-contain">
                                @elseif($existing_logo_path)
                                    <img src="{{ getAssetUrl($existing_logo_path) }}" class="h-16 object-contain">
                                @else
                                    <ion-icon name="image-outline" class="text-3xl text-gray-500 mb-2 group-hover:text-gold-400 transition-colors"></ion-icon>
                                    <span class="text-xs text-gold-400 underline">Subir Logo</span>
                                @endif
                                <input type="file" wire:model="logo" class="hidden" accept="image/*">
                            </label>
                            <div wire:loading wire:target="logo" class="text-gold-400 text-xs mt-1">Cargando imagen...</div>
                            @error('logo') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Imagen / Código QR (Opcional)</label>
                            <label class="border-2 border-dashed border-dark-border rounded-lg p-4 flex flex-col items-center justify-center text-center bg-dark-bg/30 relative h-32 hover:border-gold-400 transition-colors cursor-pointer group">
                                @if ($qr)
                                    <img src="{{ $qr->temporaryUrl() }}" class="h-24 object-contain">
                                @elseif($existing_qr_path)
                                    <img src="{{ getAssetUrl($existing_qr_path) }}" class="h-24 object-contain">
                                @else
                                    <ion-icon name="qr-code-outline" class="text-4xl text-gray-500 mb-2 group-hover:text-gold-400 transition-colors"></ion-icon>
                                    <span class="text-xs text-gold-400 underline">Subir Imagen QR</span>
                                @endif
                                <input type="file" wire:model="qr" class="hidden" accept="image/*">
                            </label>
                            <div wire:loading wire:target="qr" class="text-gold-400 text-xs mt-1">Cargando imagen...</div>
                            @error('qr') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Instrucciones de Pago</label>
                    <textarea rows="4" wire:model="instructions" placeholder="Ej. Realiza la transferencia a la siguiente cuenta y sube el comprobante para procesar tu pago..." class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400"></textarea>
                    @error('instructions') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>
            </div>


            <div class="p-5 border-t border-dark-border flex justify-end gap-3 bg-dark-bg/50 rounded-b-xl">
                <button type="button" wire:click="closeModal" class="bg-dark-card hover:bg-gray-800 border border-dark-border text-white text-xs font-bold py-2.5 px-6 rounded-lg transition-colors">
                    Cancelar
                </button>
                <button type="button" wire:click="save" class="bg-gold-400 hover:bg-gold-500 text-black text-xs font-bold py-2.5 px-6 rounded-lg transition-colors shadow-lg shadow-gold-400/20 flex items-center gap-2" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save"><ion-icon name="save-outline"></ion-icon> Guardar Método</span>
                    <span wire:loading wire:target="save"><ion-icon name="sync-outline" class="animate-spin"></ion-icon> Guardando...</span>
                </button>
            </div>

        </div>
    </div>
    @endif
</div>
