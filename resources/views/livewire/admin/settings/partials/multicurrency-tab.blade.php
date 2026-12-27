<div class="space-y-6 animate-fade-in max-w-5xl">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model="multicurrency_enabled" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-400"></div>
            </label>
        </div>

        <div class="flex items-start gap-3 mb-6">
            <div class="w-12 h-12 rounded-xl bg-gold-400/10 border border-gold-400/20 flex items-center justify-center">
                <ion-icon name="cash-outline" class="text-gold-400 text-2xl"></ion-icon>
            </div>
            <div>
                <h3 class="text-xl font-bold text-white">Sistema Multimoneda</h3>
                <p class="text-sm text-gray-400 mt-1">Configura moneda base, monedas disponibles y tasas manuales para preparar el sitio para precios localizados.</p>
            </div>
        </div>

        <div class="space-y-6 {{ !$multicurrency_enabled ? 'opacity-50 pointer-events-none' : '' }}">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Moneda Base</label>
                    <select wire:model="default_currency" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        @foreach(collect($currencies)->filter(fn ($currency) => filled($currency['code'] ?? null)) as $currency)
                            <option value="{{ $currency['code'] }}">{{ $currency['name'] ?: $currency['code'] }} ({{ $currency['code'] }})</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-gray-500 mt-1">Esta será la moneda principal que tomaremos como referencia para precios y conversiones.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Monedas Habilitadas</label>
                    <input type="text" value="{{ $supported_currencies }}" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white/80 focus:outline-none font-mono" readonly>
                    <p class="text-[10px] text-gray-500 mt-1">Se genera automáticamente según las monedas que agregues abajo.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Posición del Símbolo</label>
                    <select wire:model="currency_symbol_position" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        <option value="prefix">Antes del valor</option>
                        <option value="suffix">Después del valor</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Decimales</label>
                    <input type="number" min="0" max="4" wire:model="currency_decimal_places" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Separador de Miles</label>
                    <input type="text" maxlength="1" wire:model="currency_thousands_separator" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 font-mono" placeholder=",">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Separador Decimal</label>
                    <input type="text" maxlength="1" wire:model="currency_decimal_separator" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 font-mono" placeholder=".">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-dark-bg/40 border border-dark-border rounded-xl p-4 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Proveedor de Tasas</label>
                        <select wire:model="exchange_rate_provider" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                            <option value="manual">Manual</option>
                            <option value="api">Frankfurter API</option>
                        </select>
                    </div>
                    @if($exchange_rate_provider === 'api')
                        <div class="space-y-2 rounded-xl border border-gold-400/15 bg-gold-400/5 p-3">
                            <button type="button" wire:click="syncExchangeRates" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gold-400/30 bg-gold-400/10 px-4 py-2 text-xs font-semibold text-gold-400 transition hover:bg-gold-400/20">
                                <ion-icon name="refresh-outline" class="text-sm"></ion-icon>
                                Sincronizar ahora
                            </button>
                            <p class="text-xs text-gray-400">Obtiene los nombres y tasas actuales desde Frankfurter tomando como base 1 USD.</p>
                            @error('exchange_rate_provider')
                                <p class="text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                    <div class="flex items-center gap-2">
                        <input type="checkbox" wire:model="currency_auto_detect" id="currency-auto-detect" class="accent-gold-400">
                        <label for="currency-auto-detect" class="text-sm text-gray-400">Intentar detectar moneda local del visitante</label>
                    </div>
                    <p class="text-xs text-gray-500">Manual usa las tasas que tú escribes. Frankfurter actualiza automáticamente las tasas registradas al guardar o al pulsar sincronizar.</p>
                </div>

                <div class="bg-gold-400/5 border border-gold-400/15 rounded-xl p-4">
                    <h4 class="text-sm font-bold text-white mb-3">Criterio de conversión</h4>
                    <p class="text-sm text-gray-400">Las tasas de abajo quedan referenciadas a <span class="text-gold-400 font-semibold">1 USD</span>. Esto facilita integrar luego PayPal, Izipay y el render de precios sin rehacer la estructura.</p>
                </div>
            </div>

            <div class="bg-dark-bg/40 border border-dark-border rounded-xl p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <ion-icon name="swap-horizontal-outline" class="text-gold-400 text-lg"></ion-icon>
                        <h4 class="text-sm font-bold text-white">Monedas y Símbolos</h4>
                    </div>
                    <button type="button" wire:click="addCurrency" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gold-400/30 bg-gold-400/10 px-4 py-2 text-sm font-semibold text-gold-400 transition hover:bg-gold-400/20">
                        <ion-icon name="add-outline" class="text-base"></ion-icon>
                        Agregar moneda
                    </button>
                </div>
                <p class="text-xs text-gray-500">Cada fila define una moneda nueva. El código se usa en checkout y pasarelas; el símbolo y la tasa ya no dependen del código fuente.</p>

                <div class="space-y-4">
                    @foreach($currencies as $index => $currency)
                        @php($iconPreviewUrl = $this->currencyIconPreviewUrl($index))
                        @php($pendingIcon = $currencyIcons[$index] ?? null)

                        <div wire:key="currency-row-{{ $index }}" class="grid grid-cols-1 xl:grid-cols-[170px_120px_minmax(0,1fr)_120px_140px_52px] gap-4 rounded-xl border border-dark-border bg-dark-bg/60 p-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Icono</label>
                                <div class="rounded-xl border border-dashed border-dark-border bg-dark-bg p-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl border border-white/8 bg-white/5">
                                            @if($iconPreviewUrl)
                                                <img src="{{ $iconPreviewUrl }}" alt="Icono de {{ $currency['code'] ?: 'moneda' }}" class="h-full w-full object-cover">
                                            @else
                                                <ion-icon name="image-outline" class="text-2xl text-gray-500"></ion-icon>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1 space-y-2">
                                            <label class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gold-400/30 bg-gold-400/10 px-3 py-2 text-xs font-semibold text-gold-400 transition hover:bg-gold-400/20">
                                                <input type="file" wire:model="currencyIcons.{{ $index }}" accept=".svg,image/png,image/jpeg,image/webp,image/gif,image/avif" class="hidden">
                                                Subir icono
                                            </label>

                                            <div class="space-y-1">
                                                <p class="truncate text-[11px] text-gray-400">
                                                    {{ $pendingIcon ? $pendingIcon->getClientOriginalName() : ($currency['icon_path'] ? basename($currency['icon_path']) : 'Placeholder automático') }}
                                                </p>

                                                <div wire:loading wire:target="currencyIcons.{{ $index }}" class="text-[11px] text-gold-400">
                                                    Cargando icono...
                                                </div>
                                            </div>

                                            @if(!empty($currency['icon_path']) || $pendingIcon)
                                                <button type="button" wire:click="removeCurrencyIcon({{ $index }})" class="text-[11px] font-semibold text-red-400 transition hover:text-red-300">
                                                    Quitar icono
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="mt-3 text-[10px] text-gray-500">Acepta SVG, PNG, JPG, WEBP, GIF o AVIF. Si no subes nada, el selector mostrará un placeholder visual.</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Código</label>
                                <input type="text" maxlength="5" wire:model.live="currencies.{{ $index }}.code" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 font-mono uppercase" placeholder="USD">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                                <input type="text" wire:model.live="currencies.{{ $index }}.name" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Dólar estadounidense">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Símbolo</label>
                                <input type="text" wire:model.live="currencies.{{ $index }}.symbol" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 font-mono" placeholder="$">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tasa</label>
                                <input type="number" step="0.0001" wire:model.live="currencies.{{ $index }}.rate" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 font-mono" placeholder="1.0000">
                            </div>
                            <div class="flex items-end">
                                <button type="button" wire:click="removeCurrency({{ $index }})" class="inline-flex h-11 w-full items-center justify-center rounded-lg border border-red-500/20 bg-red-500/10 text-red-400 transition hover:bg-red-500/20" title="Eliminar moneda">
                                    <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
