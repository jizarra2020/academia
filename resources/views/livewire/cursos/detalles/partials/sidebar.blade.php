@php
    use App\Support\CurrencyManager;
@endphp
            <div class="lg:col-span-1">
                <div class="sticky top-6 space-y-6">

                    <div class="bg-dark-card rounded-2xl border border-gray-700 shadow-2xl overflow-hidden relative">
                        <div class="aspect-video bg-gray-800 relative group cursor-pointer"
                            @if($course->promo_video_url_full)
                                @click="showVideoModal = true"
                            @endif
                        >
                            @if($course->thumbnail_url)
                                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                            @endif
                            @if($course->promo_video_url_full)
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-16 h-16 bg-gold-400/90 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition duration-300">
                                        <i class="fas fa-play text-gray-900 text-xl ml-1"></i>
                                    </div>
                                </div>
                            @endif
                        </div>


                        <div class="p-6" x-data="{ selectedPlan: {{ $defaultPlanIndex ?? 0 }} }">
                            @if($course->pricing_type === 'plans' && $course->plans && count($course->plans) > 0)

                                @if(!$hasFullAccess)
                                    <p class="text-sm text-gray-400 mb-3">Elige tu plan:</p>
                                @endif
                                <div class="space-y-3 mb-4">
                                    @foreach($course->plans as $index => $plan)
                                        @php
                                            $isPurchased = $isEnrolled && $purchasedPlanIndex === $index;
                                            // Disable if: purchased OR (enrolled AND plan price <= purchased plan price)
                                            $purchasedPlanPrice = ($isEnrolled && $purchasedPlanIndex !== null && isset($course->plans[$purchasedPlanIndex]))
                                                ? ($course->plans[$purchasedPlanIndex]['price'] ?? 0)
                                                : 0;
                                            $currentPlanPrice = $plan['price'] ?? 0;
                                            $isLowerOrEqual = $isEnrolled && $purchasedPlanIndex !== null && $currentPlanPrice <= $purchasedPlanPrice;
                                            $isDisabled = $isPurchased || $isLowerOrEqual;
                                        @endphp
                                        <label
                                            class="flex items-center justify-between p-4 rounded-xl border-2 transition-all {{ $isDisabled ? 'cursor-default opacity-60' : 'cursor-pointer' }}"
                                            :class="{{ $isDisabled ? 'false' : 'selectedPlan === ' . $index }} ? 'border-gold-400 bg-gold-400/10' : 'border-gray-700 {{ !$isDisabled ? 'hover:border-gray-500' : '' }}'"
                                            @if(!$isDisabled) @click="selectedPlan = {{ $index }}" @endif
                                        >
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all {{ $isPurchased ? 'border-green-500 bg-green-500' : ($isLowerOrEqual ? 'border-gray-600 bg-gray-600' : '') }}"
                                                    :class="{{ !$isDisabled ? 'selectedPlan === ' . $index . ' ? \'border-gold-400\' : \'border-gray-500\'' : ($isPurchased ? '\'border-green-500 bg-green-500\'' : '\'border-gray-600 bg-gray-600\'') }}"
                                                >
                                                    @if($isPurchased)
                                                        <i class="fas fa-check text-white text-xs"></i>
                                                    @elseif($isLowerOrEqual)
                                                        <i class="fas fa-minus text-gray-400 text-xs"></i>
                                                    @else
                                                        <div
                                                            class="w-2.5 h-2.5 rounded-full bg-gold-400 transition-all"
                                                            x-show="selectedPlan === {{ $index }}"
                                                        ></div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="text-white font-semibold {{ $isDisabled ? 'text-gray-400' : '' }}">{{ $plan['name'] }}</span>
                                                    @if($isPurchased)
                                                        <span class="ml-2 text-xs bg-green-500/20 text-green-400 px-2 py-0.5 rounded-full font-bold">Ya tienes este plan</span>
                                                    @elseif($isLowerOrEqual)
                                                        <span class="ml-2 text-xs bg-gray-600/50 text-gray-400 px-2 py-0.5 rounded-full font-bold">Plan inferior</span>
                                                    @elseif($plan['is_main'] ?? false)
                                                        <span class="ml-2 text-xs bg-gold-400 text-gray-900 px-2 py-0.5 rounded-full font-bold">Recomendado</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <span class="text-2xl font-bold {{ $isDisabled ? 'text-gray-500' : 'text-white' }}">{{ CurrencyManager::formatConverted($plan['price'] ?? 0) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @elseif($course->pricing_type === 'subscription')

                                <div class="flex items-center gap-3 mb-4">
                                    <span class="text-3xl font-bold text-white">{{ CurrencyManager::formatConverted($course->subscription_monthly) }}</span>
                                    <span class="text-gray-400">/mes</span>
                                </div>
                            @elseif($course->is_free)

                                <div class="flex items-center gap-3 mb-4">
                                    <span class="text-3xl font-bold text-green-400">Gratis</span>
                                </div>
                            @else

                                <div class="flex items-center gap-3 mb-4">
                                    @if($hasFullAccess)
                                        <span class="text-xl font-bold text-green-400">
                                            <i class="fas fa-check-circle mr-2"></i>Comprado
                                        </span>
                                    @else
                                        <span class="text-3xl font-bold text-white">{{ CurrencyManager::formatConverted($course->sale_price ?? $course->price) }}</span>
                                        @if($course->sale_price && $course->price > $course->sale_price)
                                            <span class="text-lg text-gray-500 line-through">{{ CurrencyManager::formatConverted($course->price) }}</span>
                                            <span class="text-gold-400 text-xs font-bold border border-gold-400 rounded px-1.5 py-0.5">{{ round((($course->price - $course->sale_price) / $course->price) * 100) }}% OFF</span>
                                        @endif
                                    @endif
                                </div>
                            @endif

                            @auth
                                @if($hasFullAccess)

                                    <a href="{{ route('courses.learn', $course->slug) }}" class="w-full bg-gold-400 hover:bg-yellow-300 text-gray-900 font-bold py-3 px-4 rounded-xl transition duration-300 transform hover:-translate-y-1 mb-3 shadow-lg shadow-gold-400/20 block text-center" wire:navigate>
                                        <i class="fas fa-play mr-2"></i> Ver Curso
                                    </a>
                                @elseif($isEnrolled)

                                    <a href="{{ route('courses.learn', $course->slug) }}" class="w-full bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-xl transition mb-3 block text-center" wire:navigate>
                                        <i class="fas fa-play mr-2"></i> Continuar Curso
                                    </a>

                                    @if($nextUpgradePlanIndex !== null)
                                        <p class="text-sm text-gray-400 mb-3 text-center">Actualiza tu plan para desbloquear más lecciones:</p>
                                        <form action="{{ route('cart.buyNow') }}" method="POST" class="mb-3">
                                            @csrf
                                            <input type="hidden" name="type" value="course">
                                            <input type="hidden" name="id" value="{{ $course->id }}">
                                            <input type="hidden" name="plan_index" x-bind:value="selectedPlan">
                                            <button type="submit" class="w-full bg-gold-400 hover:bg-yellow-300 text-gray-900 font-bold py-3 px-4 rounded-xl transition duration-300 transform hover:-translate-y-1 shadow-lg shadow-gold-400/20">
                                                <i class="fas fa-arrow-up mr-2"></i> Actualizar Plan
                                            </button>
                                        </form>
                                    @endif
                                @else

                                    <form action="{{ route('cart.buyNow') }}" method="POST" class="mb-3">
                                        @csrf
                                        <input type="hidden" name="type" value="course">
                                        <input type="hidden" name="id" value="{{ $course->id }}">
                                        @if($course->pricing_type === 'plans')
                                            <input type="hidden" name="plan_index" x-bind:value="selectedPlan">
                                        @endif
                                        <button type="submit" class="w-full bg-gold-400 hover:bg-yellow-300 text-gray-900 font-bold py-3 px-4 rounded-xl transition duration-300 transform hover:-translate-y-1 shadow-lg shadow-gold-400/20">
                                            Inscribirse Ahora
                                        </button>
                                    </form>

                                    @if(!$course->is_free)
                                    @if($course->pricing_type === 'plans')
                                        <button
                                            type="button"
                                            @click="$wire.addToCart(selectedPlan)"
                                            wire:loading.attr="disabled"
                                            class="w-full bg-transparent border border-gray-600 hover:border-gray-400 text-white font-semibold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2">
                                            <span wire:loading.remove wire:target="addToCart">
                                                <ion-icon name="cart-outline" class="mr-1"></ion-icon> Añadir al Carrito
                                            </span>
                                            <span wire:loading wire:target="addToCart">
                                                <i class="fas fa-spinner fa-spin"></i> Añadiendo...
                                            </span>
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            wire:click="addToCart()"
                                            wire:loading.attr="disabled"
                                            class="w-full bg-transparent border border-gray-600 hover:border-gray-400 text-white font-semibold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2">
                                            <span wire:loading.remove wire:target="addToCart">
                                                <ion-icon name="cart-outline" class="mr-1"></ion-icon> Añadir al Carrito
                                            </span>
                                            <span wire:loading wire:target="addToCart">
                                                <i class="fas fa-spinner fa-spin"></i> Añadiendo...
                                            </span>
                                        </button>
                                    @endif
                                    @endif
                                @endif
                            @else

                                <form action="{{ route('cart.buyNow') }}" method="POST" class="mb-3">
                                    @csrf
                                    <input type="hidden" name="type" value="course">
                                    <input type="hidden" name="id" value="{{ $course->id }}">
                                    @if($course->pricing_type === 'plans')
                                        <input type="hidden" name="plan_index" x-bind:value="selectedPlan">
                                    @endif
                                    <button type="submit" class="w-full bg-gold-400 hover:bg-yellow-300 text-gray-900 font-bold py-3 px-4 rounded-xl transition duration-300 transform hover:-translate-y-1 shadow-lg shadow-gold-400/20">
                                        Inscribirse Ahora
                                    </button>
                                </form>

                                @if(!$course->is_free)
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="course">
                                    <input type="hidden" name="id" value="{{ $course->id }}">
                                    @if($course->pricing_type === 'plans')
                                        <input type="hidden" name="plan_index" x-bind:value="selectedPlan">
                                    @endif
                                    <button type="submit" class="w-full bg-transparent border border-gray-600 hover:border-gray-400 text-white font-semibold py-3 px-4 rounded-xl transition">
                                        <ion-icon name="cart-outline" class="mr-1"></ion-icon> Añadir al Carrito
                                    </button>
                                </form>
                                @endif
                            @endauth
                            <div class="mt-6 text-sm text-gray-400 space-y-3">
                                <p class="font-bold text-white mb-2">Este curso incluye:</p>
                                @if($course->includes_list && count($course->includes_list) > 0)
                                    @foreach($course->includes_list as $include)
                                        <div class="flex items-center gap-3">
                                            <i class="fas fa-{{ $include['icon'] }} w-5 text-center"></i>
                                            <span>{{ $include['text'] }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-gray-500">Información no disponible.</p>
                                @endif
                            </div>
                        </div>
                    </div>


                    @if($relatedCourses->count() > 0)
                        <div class="bg-dark-card rounded-xl border border-gray-800 p-5 shadow-lg">
                            <h4 class="font-bold text-white mb-4">Cursos Relacionados</h4>
                            <div class="space-y-4">
                                @foreach($relatedCourses as $related)
                                    <a href="{{ route('courses.show', $related->slug) }}" class="flex gap-3 group" wire:navigate>
                                        <img src="{{ $related->thumbnail_url ?: 'https://placehold.co/100x100/1e293b/white?text=Curso' }}" class="w-16 h-16 rounded-lg object-cover group-hover:opacity-80 transition" alt="{{ $related->title }}">
                                        <div>
                                            <h5 class="text-white text-sm font-medium leading-tight group-hover:text-gold-400 transition">{{ $related->title }}</h5>
                                            <div class="text-xs text-gray-500 mt-1">{{ $related->user->name }}</div>
                                            <div class="text-gold-400 text-xs mt-1 font-bold">{{ $related->formatted_price }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>


