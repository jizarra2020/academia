<div class="space-y-8 animate-fade-in" x-data>
    {{-- Encabezado del Módulo --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-dark-border pb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gold-400 uppercase tracking-wider mb-1">
                <span>Extras</span>
                <span>/</span>
                <span class="text-gray-400">Apariencia</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold text-white font-display flex items-center gap-3">
                <ion-icon name="color-palette-outline" class="text-gold-400"></ion-icon>
                Apariencia del Portal
            </h1>
            <p class="text-sm text-gray-400 mt-1">
                Selecciona, personaliza y activa la paleta visual para el portal público de la academia.
            </p>
        </div>

        {{-- Botones de Acción Global --}}
        <div class="flex flex-wrap items-center gap-3">
            @if(!$selectedTheme->is_active)
                <button wire:click="activateTheme"
                        wire:loading.attr="disabled"
                        class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-sm transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2 cursor-pointer">
                    <ion-icon name="checkmark-circle-outline" class="text-lg"></ion-icon>
                    <span>Activar en el Portal</span>
                </button>
            @else
                <span class="px-4 py-2 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-bold rounded-xl text-xs flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Plantilla Activa en Frontend
                </span>
            @endif

            <button wire:click="save"
                    wire:loading.attr="disabled"
                    class="px-6 py-2.5 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-xl text-sm transition-all shadow-lg shadow-gold-400/20 flex items-center gap-2 cursor-pointer disabled:opacity-50">
                <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                    <ion-icon name="save-outline" class="text-lg"></ion-icon>
                    Guardar Cambios
                </span>
                <span wire:loading wire:target="save" class="flex items-center gap-2">
                    <ion-icon name="sync" class="text-lg animate-spin"></ion-icon>
                    Guardando...
                </span>
            </button>
        </div>
    </div>

    {{-- Feedback Alerts --}}
    @if ($feedbackMessage)
        <div class="p-4 rounded-xl flex items-center justify-between gap-3 animate-fade-in {{ $feedbackType === 'success' ? 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-400' : ($feedbackType === 'error' ? 'bg-red-500/10 border border-red-500/30 text-red-400' : 'bg-blue-500/10 border border-blue-500/30 text-blue-400') }}">
            <div class="flex items-center gap-2.5 font-medium text-sm">
                <ion-icon name="{{ $feedbackType === 'success' ? 'checkmark-circle' : ($feedbackType === 'error' ? 'alert-circle' : 'information-circle') }}" class="text-xl shrink-0"></ion-icon>
                <span>{{ $feedbackMessage }}</span>
            </div>
            <button wire:click="$set('feedbackMessage', null)" class="text-gray-400 hover:text-white text-lg">
                <ion-icon name="close"></ion-icon>
            </button>
        </div>
    @endif

    {{-- SECCIÓN 1: SELECCIÓN DE PLANTILLAS --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <ion-icon name="grid-outline" class="text-gold-400"></ion-icon>
                    Selección de Plantilla
                </h2>
                <p class="text-xs text-gray-400">Haz clic en una tarjeta para editar sus colores independientes o activarla.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($themes as $theme)
                @php
                    $isEditing = $selectedSlug === $theme->slug;
                    $themeColors = $theme->settings ?? $theme->default_settings ?? [];
                @endphp
                <div wire:click="selectTheme('{{ $theme->slug }}')"
                     class="relative bg-dark-card rounded-2xl p-5 border transition-all duration-200 cursor-pointer flex flex-col justify-between group hover:scale-[1.01] {{ $isEditing ? 'border-gold-400 shadow-lg shadow-gold-400/10 ring-2 ring-gold-400/20' : 'border-dark-border hover:border-gray-600' }}">

                    {{-- Badges de Estado --}}
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-bold font-display {{ $isEditing ? 'text-gold-400' : 'text-white group-hover:text-gold-400' }}">
                            {{ $theme->name }}
                        </span>

                        <div class="flex items-center gap-1.5">
                            @if($theme->is_active)
                                <span class="px-2 py-0.5 bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 text-[10px] font-bold rounded-full uppercase tracking-wider flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    Activa
                                </span>
                            @endif

                            @if($isEditing)
                                <span class="px-2 py-0.5 bg-gold-400/10 border border-gold-400/30 text-gold-400 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    Editando
                                </span>
                            @endif
                        </div>
                    </div>

                    <p class="text-xs text-gray-400 line-clamp-2 mb-4 leading-relaxed">
                        {{ $theme->description }}
                    </p>

                    {{-- Vista Previa Ligera de la Paleta --}}
                    <div class="space-y-2 pt-3 border-t border-dark-border">
                        <span class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider block">Paleta Principal</span>
                        <div class="flex items-center gap-1.5 h-6 rounded-lg overflow-hidden p-1 bg-dark-bg/60 border border-dark-border">
                            {{-- Fondo --}}
                            <div class="flex-1 h-full rounded-sm" style="background-color: {{ $themeColors['bg_main'] ?? '#060600' }};" title="Fondo: {{ $themeColors['bg_main'] ?? '#060600' }}"></div>
                            {{-- Tarjeta --}}
                            <div class="flex-1 h-full rounded-sm" style="background-color: {{ $themeColors['card_bg'] ?? '#000000' }};" title="Tarjeta: {{ $themeColors['card_bg'] ?? '#000000' }}"></div>
                            {{-- Botón Principal --}}
                            <div class="flex-1 h-full rounded-sm" style="background-color: {{ $themeColors['btn_primary_bg'] ?? '#ffc800' }};" title="Primario: {{ $themeColors['btn_primary_bg'] ?? '#ffc800' }}"></div>
                            {{-- Gradiente / Acento --}}
                            <div class="flex-1 h-full rounded-sm" style="background-color: {{ $themeColors['sidebar_grad_mid'] ?? ($themeColors['link_color'] ?? '#D1A51A') }};" title="Acento: {{ $themeColors['sidebar_grad_mid'] ?? '#D1A51A' }}"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- SECCIÓN 2: PERSONALIZACIÓN DE LA PLANTILLA SELECCIONADA --}}
    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        {{-- Cabecera de la Sección de Personalización --}}
        <div class="p-6 border-b border-dark-border bg-dark-bg/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-white font-display">
                        Personalización de: <span class="text-gold-400">{{ $selectedTheme->name }}</span>
                    </h2>
                    @if($selectedTheme->is_active)
                        <span class="px-2.5 py-1 bg-emerald-500/20 text-emerald-400 text-xs font-bold rounded-lg border border-emerald-500/30">
                            Activa actualmente en el portal
                        </span>
                    @endif
                </div>
                <p class="text-xs text-gray-400 mt-1">
                    Modifica los parámetros de color para esta plantilla. Cada plantilla conserva sus valores de manera 100% independiente.
                </p>
            </div>

            {{-- Botón Restablecer Valores --}}
            <div>
                <button wire:click="confirmReset"
                        class="px-4 py-2 bg-dark-hover hover:bg-red-500/10 text-gray-300 hover:text-red-400 border border-dark-border hover:border-red-500/30 rounded-xl text-xs font-semibold transition-all flex items-center gap-1.5 cursor-pointer">
                    <ion-icon name="refresh-outline" class="text-base"></ion-icon>
                    Restablecer valores predeterminados
                </button>
            </div>
        </div>

        {{-- Filtro de Categorías / Grupos de Color --}}
        <div class="px-6 py-3 border-b border-dark-border bg-dark-bg/20 flex items-center gap-2 overflow-x-auto hide-scroll">
            @foreach($groups as $groupKey => $groupName)
                <button wire:click="$set('activeGroup', '{{ $groupKey }}')"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-all cursor-pointer {{ $activeGroup === $groupKey ? 'bg-gold-400 text-black shadow-sm' : 'text-gray-400 hover:text-white hover:bg-dark-hover' }}">
                    {{ $groupName }}
                </button>
            @endforeach
        </div>

        {{-- Grid de Campos de Color --}}
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($fields as $key => $field)
                    @if($activeGroup === 'all' || $activeGroup === $field['group'])
                        @php
                            $currentColor = $colors[$key] ?? '#000000';
                            $hasError = $errors->has("colors.{$key}");
                        @endphp
                        <div class="bg-dark-bg/40 border border-dark-border hover:border-gray-700 rounded-xl p-4 transition-all flex flex-col justify-between gap-3 group">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <label for="color-text-{{ $key }}" class="text-xs font-bold text-white group-hover:text-gold-400 transition-colors">
                                        {{ $field['label'] }}
                                    </label>
                                    <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">
                                        {{ $field['group'] }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-400 line-clamp-2 mb-2 leading-relaxed">
                                    {{ $field['description'] }}
                                </p>
                            </div>

                            {{-- Input de Color Sincronizado (Visual Picker + HEX Text) --}}
                            <div>
                                <div class="flex items-center gap-2">
                                    {{-- Selector Visual HTML5 --}}
                                    <div class="relative shrink-0 w-10 h-10 rounded-lg overflow-hidden border border-dark-border cursor-pointer shadow-inner" style="background-color: {{ $currentColor }};">
                                        <input type="color"
                                               value="{{ $currentColor }}"
                                               wire:input="updateColor('{{ $key }}', $event.target.value)"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    </div>

                                    {{-- Campo de Texto HEX --}}
                                    <div class="relative flex-1">
                                        <input type="text"
                                               id="color-text-{{ $key }}"
                                               wire:model.live.debounce.300ms="colors.{{ $key }}"
                                               maxlength="7"
                                               placeholder="#000000"
                                               class="w-full bg-dark-input border {{ $hasError ? 'border-red-500' : 'border-dark-border focus:border-gold-400' }} rounded-lg px-3 py-2 text-xs font-mono font-bold text-white uppercase focus:outline-none transition-colors">
                                    </div>

                                    {{-- Muestra rápida de color actual --}}
                                    <div class="w-7 h-7 rounded-md border border-dark-border shrink-0 shadow-sm" style="background-color: {{ $currentColor }};" title="Vista previa: {{ $currentColor }}"></div>
                                </div>

                                @error("colors.{$key}")
                                    <span class="text-[10px] text-red-400 mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Barra de Acciones Inferior --}}
        <div class="p-6 border-t border-dark-border bg-dark-bg/40 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-xs text-gray-400">
                <span>Editando: <strong class="text-white">{{ $selectedTheme->name }}</strong></span>
                <span class="mx-2">•</span>
                <span>Los cambios se aplicarán instantáneamente al guardar si la plantilla está activa.</span>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <button wire:click="confirmReset"
                        class="px-4 py-2.5 bg-dark-hover hover:bg-red-500/10 text-gray-300 hover:text-red-400 border border-dark-border hover:border-red-500/30 rounded-xl text-xs font-semibold transition-all flex items-center justify-center gap-1.5 w-full sm:w-auto cursor-pointer">
                    <ion-icon name="refresh-outline" class="text-base"></ion-icon>
                    Restablecer valores
                </button>

                @if(!$selectedTheme->is_active)
                    <button wire:click="activateTheme"
                            class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-xs transition-all shadow-lg shadow-emerald-500/20 flex items-center justify-center gap-1.5 w-full sm:w-auto cursor-pointer">
                        <ion-icon name="checkmark-circle-outline" class="text-base"></ion-icon>
                        Activar plantilla
                    </button>
                @endif

                <button wire:click="save"
                        wire:loading.attr="disabled"
                        class="px-6 py-2.5 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-xl text-xs transition-all shadow-lg shadow-gold-400/20 flex items-center justify-center gap-2 w-full sm:w-auto cursor-pointer disabled:opacity-50">
                    <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                        <ion-icon name="save-outline" class="text-base"></ion-icon>
                        Guardar cambios
                    </span>
                    <span wire:loading wire:target="save" class="flex items-center gap-2">
                        <ion-icon name="sync" class="text-base animate-spin"></ion-icon>
                        Guardando...
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL DE CONFIRMACIÓN DE RESTABLECIMIENTO --}}
    @if($showResetModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-fade-in">
            <div class="bg-dark-card border border-dark-border rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-6" @click.away="$wire.cancelReset()">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center shrink-0 border border-red-500/20 text-2xl">
                        <ion-icon name="warning-outline"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white font-display">¿Restablecer Plantilla?</h3>
                        <p class="text-xs text-gray-400">Esta acción recuperará los valores de fábrica.</p>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-dark-bg/60 border border-dark-border space-y-2 text-xs text-gray-300">
                    <p>
                        Se restablecerá <strong>ÚNICAMENTE</strong> la configuración de color de:
                    </p>
                    <p class="text-gold-400 font-bold text-sm">
                        {{ $selectedTheme->name }}
                    </p>
                    @if($selectedTheme->slug === 'academy-classic')
                        <p class="text-emerald-400 text-[11px] pt-1">
                            ✓ Se restaurará el preset original con los colores institucionales (#D1A51A, #FFE71D, #DFB619 y fondo original).
                        </p>
                    @else
                        <p class="text-gray-400 text-[11px] pt-1">
                            Las demás plantillas no se verán afectadas.
                        </p>
                    @endif
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button wire:click="cancelReset"
                            class="px-4 py-2.5 bg-dark-hover hover:bg-gray-800 text-gray-300 font-semibold rounded-xl text-xs transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <button wire:click="resetToDefaults"
                            class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl text-xs transition-all shadow-lg shadow-red-500/20 flex items-center gap-1.5 cursor-pointer">
                        <ion-icon name="refresh-outline" class="text-base"></ion-icon>
                        Sí, Restablecer
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
