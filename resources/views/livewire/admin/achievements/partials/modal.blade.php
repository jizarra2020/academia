{{-- ─── Achievement Create / Edit Modal ─────────────────────────────── --}}
@if($showModal)
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm p-4"
     x-data x-show="true"
     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

    <div class="relative w-full max-w-2xl bg-dark-card border border-dark-border rounded-2xl shadow-2xl overflow-hidden"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">

        {{-- Header --}}
        <div class="bg-gray-800/50 px-6 py-4 border-b border-dark-border flex justify-between items-center">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="trophy" class="text-gold-400"></ion-icon>
                {{ $editingId ? 'Editar Logro' : 'Crear Nuevo Logro' }}
            </h3>
            <button wire:click="closeModal" type="button" class="text-gray-400 hover:text-white transition-colors p-1 rounded-full hover:bg-white/10">
                <ion-icon wire:ignore name="close" class="text-xl"></ion-icon>
            </button>
        </div>

        {{-- Body --}}
        <div class="p-6 max-h-[80vh] overflow-y-auto space-y-6">

            {{-- Validation Errors --}}
            @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 rounded-lg p-4 text-sm text-red-400 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
            @endif

            {{-- Nombre y Descripción --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-bold text-gray-300 mb-2">Nombre del Logro</label>
                    <input wire:model="name" type="text" placeholder="Ej: Super Vendedor"
                        class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none @error('name') border-red-500 @enderror">
                </div>
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-bold text-gray-300 mb-2">Descripción</label>
                    <textarea wire:model="description" rows="2" placeholder="Breve descripción..."
                        class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none resize-none"></textarea>
                </div>
            </div>

            {{-- Icono y Color --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">Emoji / Icono</label>
                    <input wire:model="icon" type="text" placeholder="Ej: 🏆"
                        class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none @error('icon') border-red-500 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">Color del Tema</label>
                    <select wire:model="color"
                        class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none">
                        <option value="gold">Dorado (Gold)</option>
                        <option value="blue">Azul (Blue)</option>
                        <option value="green">Verde (Green)</option>
                        <option value="purple">Morado (Purple)</option>
                        <option value="red">Rojo (Red)</option>
                        <option value="pink">Rosa (Pink)</option>
                        <option value="indigo">Indigo</option>
                    </select>
                </div>
            </div>

            <hr class="border-dark-border">

            {{-- Condición de Desbloqueo --}}
            <div>
                <h4 class="text-sm font-bold text-white mb-4 uppercase tracking-wider">Condición de Desbloqueo</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Tipo de Disparador</label>
                        <select wire:model.live="triggerType"
                            class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none">
                            <option value="manual">Manual (Asignado por Admin)</option>
                            <option value="role">Cambio de Rol (Afiliado/Instructor/VIP)</option>
                            <option value="count">Contador (Blogs, Ventas, Recursos)</option>
                            <option value="amount">Monto Financiero (Ventas Totales)</option>
                            <option value="time">Tiempo (Antigüedad)</option>
                        </select>
                    </div>

                    {{-- Valor Objetivo --}}
                    @if(in_array($triggerType, ['count', 'amount', 'time']))
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">
                            @if($triggerType === 'count') Cantidad Requerida
                            @elseif($triggerType === 'amount') Monto Acumulado ($)
                            @else Cantidad de Tiempo
                            @endif
                        </label>
                        <input wire:model="triggerValue" type="number" placeholder="Ej: 10, 1000, 30"
                            class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none">
                    </div>
                    @endif

                    {{-- Selección Específica --}}
                    @if($triggerType === 'count')
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Selección Específica</label>
                        <select wire:model="triggerEvent"
                            class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none">
                            <option value="blogs">Blogs Publicados</option>
                            <option value="resources">Recursos Subidos</option>
                            <option value="services">Servicios Creados</option>
                            <option value="sales_count">Número de Ventas</option>
                        </select>
                    </div>
                    @elseif($triggerType === 'time')
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Unidad de Tiempo</label>
                        <select wire:model="triggerEvent"
                            class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none">
                            <option value="days">Días</option>
                            <option value="months">Meses</option>
                            <option value="years">Años</option>
                        </select>
                    </div>
                    @elseif($triggerType === 'role')
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Selección Específica</label>
                        <select wire:model="triggerEvent"
                            class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none">
                            <option value="affiliate_approved">Convertirse en Afiliado</option>
                            <option value="instructor_approved">Convertirse en Instructor</option>
                            <option value="vip_purchased">Suscripción VIP</option>
                        </select>
                    </div>
                    @endif
                </div>
            </div>

            {{-- XP --}}
            <div class="bg-dark-bg p-4 rounded-xl border border-dark-border">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold text-white">Recompensa XP</span>
                    <input wire:model="xp" type="number" placeholder="Cantidad" min="0"
                        class="w-24 bg-dark-card border border-dark-border rounded px-2 py-1 text-white text-sm focus:border-gold-400 outline-none">
                    <span class="text-xs text-gray-500">Puntos de experiencia</span>
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 pt-2">
                <button wire:click="closeModal" type="button"
                    class="px-4 py-2 rounded-lg border border-dark-border text-gray-300 hover:bg-white/5 transition-colors font-medium">
                    Cancelar
                </button>
                <button wire:click="save" wire:loading.attr="disabled" type="button"
                    class="px-6 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-yellow-300 transition-colors shadow-lg shadow-gold-400/20 disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Guardar Logro</span>
                    <span wire:loading wire:target="save">Guardando...</span>
                </button>
            </div>

        </div>
    </div>
</div>
@endif
