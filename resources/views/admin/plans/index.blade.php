<div>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Gestión de Planes y Comisiones</h1>
            <p class="text-sm text-gray-500">Configura suscripciones, planes de instructores y socios VIP</p>
        </div>
    </div>
    <div class="border-b border-dark-border mt-6">
        <nav class="flex gap-6 overflow-x-auto" id="tabs-nav">
            <button wire:click="switchTab('subscription')" class="{{ $activeTab === 'subscription' ? 'tab-active border-gold-400 text-gold-400' : 'tab-inactive border-transparent text-gray-500 hover:text-white' }} py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 border-b-2">
                <ion-icon name="card-outline" class="text-lg"></ion-icon> Suscripciones Usuarios
            </button>
            <button wire:click="switchTab('instructor')" class="{{ $activeTab === 'instructor' ? 'tab-active border-gold-400 text-gold-400' : 'tab-inactive border-transparent text-gray-500 hover:text-white' }} py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2">
                <ion-icon name="easel-outline" class="text-lg"></ion-icon> Planes Instructores
            </button>
            <button wire:click="switchTab('vip')" class="{{ $activeTab === 'vip' ? 'tab-active border-gold-400 text-gold-400' : 'tab-inactive border-transparent text-gray-500 hover:text-white' }} py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2">
                <ion-icon name="diamond-outline" class="text-lg"></ion-icon> Socios VIP
            </button>
        </nav>
    </div>
    @if($activeTab === 'subscription')
    <div class="space-y-6 animate-fade-in mt-6">
        <div class="flex justify-end">
            <button wire:click="openModal('subscription')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
                <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nuevo Plan Usuario
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($filteredPlans as $plan)
            <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-gold-400/50 transition-all">
                @if($plan->price == 0)
                    <div class="absolute top-0 right-0 bg-gray-700 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">Gratis</div>
                @else
                     <div class="absolute top-0 right-0 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">Activo</div>
                @endif
                <h3 class="text-xl font-bold text-white mb-2">{{ $plan->name }}</h3>
                <p class="text-gold-400 text-2xl font-bold mb-4">${{ $plan->price }}<span class="text-sm text-gray-500 font-normal">/{{ $plan->billing_cycle }}</span></p>
                    <div class="space-y-3 mb-6">
                    <div class="text-sm text-gray-400"><strong class="text-white">Acceso Recursos:</strong> 
                        {{ ($plan->metadata['download_limit'] ?? 0) > 50 ? 'Total' : 'Limitado (' . ($plan->metadata['download_limit'] ?? 0) . ')' }}
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if(isset($plan->metadata['allowed_categories']) && is_array($plan->metadata['allowed_categories']))
                            @foreach(\App\Models\ResourceCategory::whereIn('id', $plan->metadata['allowed_categories'])->get() as $cat)
                                <span class="bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded text-xs">{{ $cat->name }}</span>
                            @endforeach
                        @endif
                        @foreach(array_slice($plan->features ?? [], 0, 2) as $feat) <span class="bg-gray-700/50 text-gray-300 px-2 py-0.5 rounded text-xs">{{ $feat }}</span> @endforeach
                    </div>
                    <div class="text-sm text-gray-400 mt-2"><strong class="text-white">Cursos VIP:</strong> 
                        @if(!empty($plan->metadata['access_vip'])) <span class="text-green-400">Incluido</span> @else <span class="text-red-400">No Incluido</span> @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    <button wire:click="edit({{ $plan->id }})" class="flex-1 bg-dark-bg border border-dark-border hover:text-gold-400 text-gray-300 py-2 rounded-lg transition-colors flex justify-center items-center gap-2">
                        <ion-icon name="create-outline"></ion-icon> Editar
                    </button>
                    @if(auth()->user()->hasRole('super-admin'))
                    <button wire:click="delete({{ $plan->id }})" class="p-2 bg-dark-bg border border-dark-border hover:text-red-500 text-gray-300 rounded-lg transition-colors">
                        <ion-icon name="trash-outline"></ion-icon>
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @if($activeTab === 'instructor')
    <div class="space-y-6 animate-fade-in mt-6">
        <div class="flex justify-end">
            <button wire:click="openModal('instructor')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
                <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nuevo Nivel Instructor
            </button>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Nivel</th>
                        <th class="p-4 font-medium border-b border-dark-border">Cursos Gratis Permitidos</th>
                        <th class="p-4 font-medium border-b border-dark-border">Comisión por Venta</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                     @foreach($filteredPlans as $plan)
                    <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="p-4 flex items-center gap-2">
                            <span class="font-bold text-white">{{ $plan->name }}</span>
                            @if(($plan->metadata['commission_percent'] ?? 0) > 60)<ion-icon name="star" class="text-gold-400"></ion-icon>@endif
                        </td>
                        <td class="p-4 text-gray-300">
                             {{ empty($plan->metadata['max_free_courses']) ? 'Ilimitado' : 'Máx ' . $plan->metadata['max_free_courses'] .' Gratis' }}
                        </td>
                        <td class="p-4 font-bold text-green-400">{{ $plan->metadata['commission_percent'] ?? 0 }}%</td>
                        <td class="p-4 text-center">
                            <button wire:click="edit({{ $plan->id }})" class="text-gray-400 hover:text-gold-400 mr-2"><ion-icon name="create-outline" class="text-lg"></ion-icon></button>
                            @if(auth()->user()->hasRole('super-admin'))
                            <button wire:click="delete({{ $plan->id }})" class="text-gray-400 hover:text-red-500"><ion-icon name="trash-outline" class="text-lg"></ion-icon></button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    @if($activeTab === 'vip')
    <div class="space-y-6 animate-fade-in mt-6">
        <div class="flex justify-end">
            <button wire:click="openModal('vip')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
                <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nuevo Plan VIP
            </button>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($filteredPlans as $plan)
            <div class="bg-gradient-to-br from-dark-card to-dark-bg border border-gold-400/30 rounded-xl p-6 relative">
                <div class="absolute -top-3 -right-3">
                        <ion-icon name="diamond" class="text-4xl text-gold-400 drop-shadow-[0_0_10px_rgba(255,200,0,0.3)]"></ion-icon>
                </div>
                <h3 class="text-2xl font-display font-bold text-white mb-1">{{ $plan->name }}</h3>
                <p class="text-sm text-gray-400 mb-6">Acceso total y máximas comisiones</p>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-dark-bg p-3 rounded-lg border border-dark-border">
                        <span class="text-xs text-gray-500 block">Comisión Cursos</span>
                        <span class="text-xl font-bold text-gold-400">{{ $plan->metadata['commission_course'] ?? 0 }}%</span>
                    </div>
                    <div class="bg-dark-bg p-3 rounded-lg border border-dark-border">
                        <span class="text-xs text-gray-500 block">Comisión Servicios</span>
                        <span class="text-xl font-bold text-gold-400">{{ $plan->metadata['commission_service'] ?? 0 }}%</span>
                    </div>
                    <div class="bg-dark-bg p-3 rounded-lg border border-dark-border">
                        <span class="text-xs text-gray-500 block">Comisión Prompts</span>
                        <span class="text-xl font-bold text-gold-400">{{ $plan->metadata['commission_prompt'] ?? 0 }}%</span>
                    </div>
                    <div class="bg-dark-bg p-3 rounded-lg border border-dark-border">
                        <span class="text-xs text-gray-500 block">Comisión Recursos</span>
                        <span class="text-xl font-bold text-gold-400">{{ $plan->metadata['commission_resource'] ?? 0 }}%</span>
                    </div>
                </div>
                <div class="mb-6">
                        <div class="flex items-center gap-2 text-sm text-green-400 mb-2">
                        <ion-icon name="checkmark-circle"></ion-icon>
                        <strong>Acceso Total a Contenidos VIP</strong>
                    </div>
                        <div class="flex items-center gap-2 text-sm text-green-400">
                        <ion-icon name="checkmark-circle"></ion-icon>
                        <strong>{{ $plan->price }} / {{ $plan->billing_cycle }}</strong>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button wire:click="edit({{ $plan->id }})" class="flex-1 bg-dark-hover hover:bg-dark-card border border-dark-border hover:border-gold-400 text-white font-bold py-2 rounded-lg transition-all">Editar</button>
                    @if(auth()->user()->hasRole('super-admin'))
                    <button wire:click="delete({{ $plan->id }})" class="flex-1 bg-dark-hover hover:bg-dark-card border border-dark-border hover:border-red-500 text-white font-bold py-2 rounded-lg transition-all">Eliminar</button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @if($showModal)
    <div class="fixed inset-0 z-[60]">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="$set('showModal', false)"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up max-h-[90vh] overflow-y-auto">
            <h3 class="text-xl font-bold text-white mb-4">
               {{ $isEditing ? 'Editar' : 'Configurar' }} 
               @if($modalType == 'subscription') Plan de Usuario
               @elseif($modalType == 'instructor') Nivel Instructor
               @elseif($modalType == 'vip') Plan Socio VIP
               @endif
            </h3>
            <form wire:submit.prevent="save" class="space-y-4">
                <input type="text" wire:model="name" placeholder="Nombre del Plan" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white placeholder-gray-500 mb-2">
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Descripción</label>
                    <textarea wire:model="description" rows="3" placeholder="Descripción del plan que se mostrará al usuario" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white placeholder-gray-500 resize-none focus:border-gold-400 focus:outline-none"></textarea>
                    @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gold-400 uppercase mb-3 flex items-center gap-2">
                        <ion-icon name="pricetag-outline"></ion-icon> Precios del Plan
                    </h4>
                    <div class="space-y-3 mb-3">
                        @foreach($priceVariants as $index => $variant)
                        <div class="flex gap-2 items-start bg-dark-bg p-3 rounded-lg border border-dark-border animate-fade-in-up" wire:key="variant-{{ $index }}">
                            <div class="flex-1">
                                <label class="block text-[10px] text-gray-400 uppercase mb-1">Ciclo</label>
                                <select wire:model="priceVariants.{{ $index }}.cycle" class="w-full bg-dark-card border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm focus:outline-none focus:border-gold-400">
                                    <option value="monthly">Mensual</option>
                                    <option value="yearly">Anual</option>
                                    <option value="lifetime">Lifetime</option>
                                </select>
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] text-gray-400 uppercase mb-1">Precio ($)</label>
                                <input type="number" wire:model="priceVariants.{{ $index }}.price" step="0.01" placeholder="0.00" class="w-full bg-dark-card border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm placeholder-gray-500 focus:border-gold-400 focus:outline-none">
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] text-gray-400 uppercase mb-1">Descuento ($)</label>
                                <input type="number" wire:model="priceVariants.{{ $index }}.discount_price" step="0.01" placeholder="Opcional" class="w-full bg-dark-card border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm placeholder-gray-500 focus:border-gold-400 focus:outline-none">
                            </div>
                            <div class="pt-5">
                                @if(count($priceVariants) > 1)
                                <button type="button" wire:click="removePriceVariant({{ $index }})" class="text-gray-500 hover:text-red-500 p-1">
                                    <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                </button>
                                @else
                                <span class="text-gray-700 p-1 cursor-not-allowed">
                                    <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                </span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" wire:click="addPriceVariant" class="text-xs font-bold text-gold-400 hover:text-white flex items-center gap-1 transition-colors">
                        <ion-icon name="add-circle-outline"></ion-icon> Añadir Precio
                    </button>
                    @error('priceVariants') <span class="text-red-500 text-xs block mt-2">{{ $message }}</span> @enderror
                    @error('priceVariants.*.price') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                </div>
                @if($modalType === 'subscription')
                    <h4 class="text-sm font-bold text-gold-400 uppercase mt-4">Permisos de Biblioteca (Recursos Premium)</h4>
                    <p class="text-xs text-gray-500 mb-2">Solo categorías padre. Lo seleccionado aparecerá como incluido en el plan.</p>
                    <div class="grid grid-cols-2 gap-2">
                        @forelse($resourceCategories as $category)
                        <label class="flex items-center gap-2 text-sm text-gray-300">
                            <input type="checkbox" wire:model="metadata.allowed_categories" value="{{ $category->id }}" class="accent-gold-400"> 
                            {{ $category->name }}
                        </label>
                        @empty
                        <div class="col-span-2 text-xs text-gray-500 italic">
                            No hay categorías de recursos creadas. <a href="{{ route('admin.resources.index') }}" class="text-gold-400 hover:underline">Crear categorías</a>
                        </div>
                        @endforelse
                    </div>
                    <h4 class="text-sm font-bold text-gold-400 uppercase mt-4">Límites de Uso</h4>
                    <div class="grid grid-cols-2 gap-4 mt-2">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Descargas por día</label>
                            <input type="number" wire:model="metadata.download_limit" placeholder="Ej: 5 (-1 = ilimitado)" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white placeholder-gray-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Vistas/Copias Prompts por día</label>
                            <input type="number" wire:model="metadata.prompt_view_limit" placeholder="Ej: 10 (-1 = ilimitado)" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white placeholder-gray-500">
                        </div>
                    </div>
                    <h4 class="text-sm font-bold text-gold-400 uppercase mt-4">Otros Accesos</h4>
                    <label class="flex items-center gap-2 text-sm text-gray-300 bg-dark-bg p-3 rounded-lg border border-dark-border">
                        <input type="checkbox" wire:model="metadata.access_vip" class="accent-gold-400"> Acceso a Cursos Vip
                    </label>
                @endif
                @if($modalType === 'instructor')
                   <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Máx. Cursos Gratis (Auditables)</label>
                            <input type="number" wire:model="metadata.max_free_courses" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white placeholder-gray-500" placeholder="0 = ilimitado">
                        </div>
                            <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Comisión Venta (%)</label>
                            <input type="number" wire:model="metadata.commission_percent" max="100" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white placeholder-gray-500" placeholder="Ej: 70">
                        </div>
                    </div>
                @endif
                @if($modalType === 'vip')
                    <label class="flex items-center gap-2 text-sm text-white bg-gold-400/10 p-3 rounded-lg border border-gold-400/20 mb-4">
                        <input type="checkbox" checked disabled class="accent-gold-400"> 
                        <div>
                            <span class="font-bold block">Acceso Total VIP</span>
                            <span class="text-xs text-gray-400">El socio puede ver/descargar todo el contenido VIP</span>
                        </div>
                    </label>
                    <h4 class="text-sm font-bold text-white uppercase border-b border-dark-border pb-1">Tabla de Comisiones (%)</h4>
                    <div class="grid grid-cols-2 gap-4">
                            <div>
                            <label class="block text-[10px] text-gray-400 uppercase mb-1">Cursos</label>
                            <input type="number" wire:model="metadata.commission_course" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm">
                        </div>
                            <div>
                            <label class="block text-[10px] text-gray-400 uppercase mb-1">Servicios</label>
                            <input type="number" wire:model="metadata.commission_service" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm">
                        </div>
                            <div>
                            <label class="block text-[10px] text-gray-400 uppercase mb-1">Prompts</label>
                            <input type="number" wire:model="metadata.commission_prompt" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm">
                        </div>
                            <div>
                            <label class="block text-[10px] text-gray-400 uppercase mb-1">Recursos</label>
                            <input type="number" wire:model="metadata.commission_resource" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm">
                        </div>
                    </div>
                @endif
                <div>
                    <h4 class="text-sm font-bold text-gold-400 uppercase mt-4 mb-2">Características Adicionales</h4>
                    <div class="space-y-2 mb-3">
                        @foreach($features as $index => $feature)
                        <div class="flex gap-2 animate-fade-in-up">
                            <input type="text" wire:model="features.{{$index}}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-1.5 text-white text-sm placeholder-gray-500 focus:border-gold-400 focus:outline-none">
                            <button type="button" wire:click="removeFeature({{$index}})" class="text-gray-500 hover:text-red-500"><ion-icon name="trash-outline"></ion-icon></button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" wire:click="addFeature" class="text-xs font-bold text-gold-400 hover:text-white flex items-center gap-1">
                        <ion-icon name="add"></ion-icon> Añadir Característica
                    </button>
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" wire:click="$set('showModal', false)" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">
                        Guardar {{ $modalType === 'instructor' ? 'Nivel' : 'Plan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>