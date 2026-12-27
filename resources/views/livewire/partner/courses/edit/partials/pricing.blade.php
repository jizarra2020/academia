        <div id="view-pricing" class="max-w-4xl mx-auto space-y-8 animate-fade-in" x-show="activeTab === 'pricing'" x-cloak wire:ignore.self>
            <div class="bg-gradient-to-r from-dark-card to-dark-panel border border-gold-400/30 rounded-xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gold-400/10 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <ion-icon name="diamond" class="text-gold-400"></ion-icon>
                            Incluir en Planes de Socio VIP
                        </h2>
                    </div>
                    <label class="relative inline-block w-12 mr-2 align-middle cursor-pointer">
                        <input type="checkbox" wire:model="include_in_vip" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                        <div class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-700"></div>
                    </label>
                </div>
            </div>

            <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
                <h2 class="text-xl font-bold text-white mb-6">Configuración de Venta</h2>
                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" wire:model.live="pricing_type" value="one-time" class="peer hidden">
                        <div class="h-full p-4 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 text-center flex flex-col items-center justify-center gap-2">
                            <ion-icon name="wallet" class="text-2xl mb-1"></ion-icon>
                            <div><span class="block font-bold text-white">Precio único</span></div>
                        </div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" wire:model.live="pricing_type" value="subscription" class="peer hidden">
                        <div class="h-full p-4 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 text-center flex flex-col items-center justify-center gap-2">
                            <ion-icon name="repeat" class="text-2xl mb-1"></ion-icon>
                            <div><span class="block font-bold text-white">Suscripción</span></div>
                        </div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" wire:model.live="pricing_type" value="plans" class="peer hidden">
                        <div class="h-full p-4 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 text-center flex flex-col items-center justify-center gap-2">
                            <ion-icon name="layers" class="text-2xl mb-1"></ion-icon>
                            <div><span class="block font-bold text-white">Por Planes</span></div>
                        </div>
                    </label>
                </div>

                @if($pricing_type === 'one-time')
                <div class="animate-fade-in space-y-6" x-data="{ hasDiscount: $wire.entangle('has_discount'), discountType: $wire.entangle('discount_type') }">
                    <div class="max-w-sm">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Precio Regular ($)</label>
                        <input type="number" wire:model.blur="price" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                    </div>

                    <div class="border border-dark-border rounded-xl overflow-hidden bg-dark-bg">
                        <div class="flex items-center justify-between p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-red-500/10 border border-red-500/30 flex items-center justify-center">
                                    <ion-icon name="pricetag" class="text-red-400"></ion-icon>
                                </div>
                                <div>
                                    <span class="block font-bold text-white text-sm">Añadir descuento</span>
                                    <span class="block text-xs text-gray-500">Crea una oferta por tiempo limitado</span>
                                </div>
                            </div>
                            <label class="relative inline-block w-12 align-middle cursor-pointer">
                                <input type="checkbox" x-model="hasDiscount" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                                <div class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-700"></div>
                            </label>
                        </div>

                        <div x-show="hasDiscount" x-cloak class="border-t border-dark-border p-4 space-y-4 animate-fade-in">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Tipo de descuento</label>
                                <div class="flex gap-3">
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" x-model="discountType" value="percentage" class="peer hidden">
                                        <div class="p-3 rounded-lg border border-dark-border bg-dark-input peer-checked:border-red-400 peer-checked:bg-red-400/10 text-center">
                                            <span class="block font-bold text-white text-sm">Porcentaje (%)</span>
                                        </div>
                                    </label>
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio" x-model="discountType" value="fixed" class="peer hidden">
                                        <div class="p-3 rounded-lg border border-dark-border bg-dark-input peer-checked:border-red-400 peer-checked:bg-red-400/10 text-center">
                                            <span class="block font-bold text-white text-sm">Monto fijo ($)</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-2">
                                        <span x-text="discountType === 'percentage' ? 'Porcentaje de descuento (%)' : 'Descuento fijo ($)'"></span>
                                    </label>
                                    <input type="number" wire:model.blur="discount_value" step="0.01" min="0" :placeholder="discountType === 'percentage' ? 'Ej: 30' : 'Ej: 15.00'" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-400">
                                    @error('discount_value') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400 mb-2">El descuento finaliza el</label>
                                    <input type="date" wire:model.blur="discount_ends_at" min="{{ now()->format('Y-m-d') }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-400 [color-scheme:dark]">
                                    @error('discount_ends_at') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 flex items-center gap-1.5">
                                <ion-icon name="information-circle-outline"></ion-icon>
                                La oferta se mostrará destacada en la página del curso hasta la fecha de finalización.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                @if($pricing_type === 'subscription')
                <div class="animate-fade-in space-y-4">
                    <div class="bg-dark-bg p-4 rounded-lg border border-dark-border grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Mensual ($)</label>
                            <input type="number" wire:model.blur="subscription_monthly" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Trimestral ($)</label>
                            <input type="number" wire:model.blur="subscription_quarterly" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Anual ($)</label>
                            <input type="number" wire:model.blur="subscription_yearly" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400">
                        </div>
                    </div>
                </div>
                @endif

                @if($pricing_type === 'plans')
                <div class="animate-fade-in space-y-4">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm text-gray-400">Define diferentes niveles de acceso.</p>
                        <button type="button" wire:click="addPlan" class="text-xs font-bold text-gold-400 border border-gold-400/30 bg-gold-400/5 px-3 py-1.5 rounded-lg">
                            + Crear Nuevo Plan
                        </button>
                    </div>
                    <div class="space-y-4">
                        @foreach($plans as $index => $plan)
                        <div class="relative group plan-item" wire:key="plan-{{ $plan['id'] ?? $index }}">
                            <label class="block cursor-pointer">
                                <input type="radio" wire:click="setMainPlan({{ $index }})" name="main_plan_index" class="plan-radio peer sr-only" {{ $plan['is_main'] ? 'checked' : '' }}>
                                <div class="p-4 rounded-lg bg-dark-bg border border-dark-border peer-checked:border-gold-400 peer-checked:bg-gold-400/5 transition-all">
                                    <div class="flex items-center justify-between gap-4 mb-3">
                                        <div class="flex-1">
                                            <input type="text" wire:model.blur="plans.{{ $index }}.name" class="bg-transparent border-b border-transparent hover:border-gray-600 focus:border-gold-400 focus:outline-none text-white font-bold w-full" placeholder="Nombre del Plan">
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-gray-500 text-sm">$</span>
                                            <input type="number" wire:model.blur="plans.{{ $index }}.price" step="0.01" class="w-24 bg-dark-input border border-dark-border rounded px-2 py-1 text-white text-right focus:border-gold-400 focus:outline-none">
                                            <button type="button" class="text-gray-500 hover:text-red-500 ml-2" wire:click="removePlan({{ $index }})"><ion-icon name="trash-outline"></ion-icon></button>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 peer-checked:text-gold-400">
                                        <div class="w-4 h-4 rounded-full border border-current flex items-center justify-center">
                                            <div class="w-2 h-2 rounded-full bg-current opacity-0 peer-checked:opacity-100 check-icon"></div>
                                        </div>
                                        <span>Marcar como Plan Principal (Desbloquea Todo)</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
