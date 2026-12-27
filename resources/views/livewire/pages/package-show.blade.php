<div class="min-h-screen bg-dark-bg text-gray-300">


    <div class="relative bg-gradient-to-br from-dark-panel via-dark-bg to-dark-bg border-b border-dark-border overflow-hidden">
        <div class="absolute inset-0 bg-gold-400/5 pointer-events-none"></div>
        <div class="max-w-6xl mx-auto px-6 py-16 md:py-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>

                    <nav class="flex items-center gap-2 text-xs text-gray-500 mb-4">
                        <a href="{{ route('home') }}" class="hover:text-gold-400">Inicio</a>
                        <span>/</span>
                        <span class="text-gray-400">Paquetes</span>
                        <span>/</span>
                        <span class="text-white">{{ Str::limit($package->title, 30) }}</span>
                    </nav>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-gold-400/10 border border-gold-400/30 text-gold-400 text-xs font-bold rounded-full mb-4">
                        <ion-icon name="cube"></ion-icon> Paquete de {{ $courses->count() }} Cursos
                    </span>

                    <h1 class="text-3xl md:text-4xl font-bold text-white leading-tight mb-4">{{ $package->title }}</h1>

                    @if($package->description)
                        <p class="text-gray-400 text-base leading-relaxed mb-6">{{ $package->description }}</p>
                    @endif


                    @if($package->discount_percent > 0)
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-green-500/10 border border-green-500/20 rounded-xl text-green-400 text-sm font-bold mb-6">
                            <ion-icon name="trending-down"></ion-icon>
                            Ahorra {{ $package->discount_percent }}% comprando el paquete
                        </div>
                    @endif


                    <div class="flex items-center gap-3 text-sm text-gray-400">
                        <img src="{{ $instructor->profile_photo_url }}" alt="{{ $instructor->name }}" class="w-8 h-8 rounded-full border border-gray-600">
                        <span>Por <a href="{{ route('profile.show', $instructor) }}" class="text-white hover:text-gold-400 font-medium">{{ $instructor->name }}</a></span>
                    </div>
                </div>


                <div>
                    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-2xl sticky top-24">
                        @if($package->image_url)
                            <img src="{{ $package->image_url }}" alt="{{ $package->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-gold-400/20 to-dark-bg flex items-center justify-center">
                                <ion-icon name="cube-outline" class="text-6xl text-gold-400/40"></ion-icon>
                            </div>
                        @endif

                        <div class="p-6">
                            <div class="flex items-end gap-3 mb-1">
                                <span class="text-4xl font-bold text-white">{{ \App\Support\CurrencyManager::formatConverted($package->display_price) }}</span>
                                @if($package->sale_price && $package->price > $package->sale_price)
                                    <span class="text-lg text-gray-500 line-through mb-1">{{ \App\Support\CurrencyManager::formatConverted($package->price) }}</span>
                                @endif
                            </div>

                            @if($package->total_original_price > $package->display_price)
                                <p class="text-xs text-gray-500 mb-4">
                                    Precio individual total: <span class="text-gray-300">{{ \App\Support\CurrencyManager::formatConverted($package->total_original_price) }}</span>
                                </p>
                            @endif

                            @auth
                                @php
                                    $user = auth()->user();
                                    $enrolledCourseIds = $user->enrolledCourses()->pluck('courses.id')->toArray() ?? [];
                                    $allEnrolled = $courses->every(fn($c) => in_array($c->id, $enrolledCourseIds));
                                @endphp

                                @if($allEnrolled)
                                    <div class="w-full py-3 bg-green-500/10 border border-green-500/30 text-green-400 text-sm font-bold rounded-xl text-center flex items-center justify-center gap-2">
                                        <ion-icon name="checkmark-circle"></ion-icon> Ya tienes todos los cursos
                                    </div>
                                @else
                                    <form action="{{ route('cart.buyNow') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="course_package">
                                        <input type="hidden" name="id" value="{{ $package->id }}">
                                        <button type="submit" class="w-full py-3.5 bg-gold-400 hover:bg-gold-500 text-black font-bold text-base rounded-xl transition-colors shadow-lg shadow-gold-400/20">
                                            Comprar Paquete Completo
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full py-3.5 bg-gold-400 hover:bg-gold-500 text-black font-bold text-base rounded-xl transition-colors text-center shadow-lg shadow-gold-400/20">
                                    Iniciar Sesión para Comprar
                                </a>
                            @endauth

                            <div class="mt-4 space-y-2 text-xs text-gray-500">
                                <div class="flex items-center gap-2"><ion-icon name="checkmark-circle" class="text-green-400"></ion-icon> Acceso completo a todos los cursos</div>
                                <div class="flex items-center gap-2"><ion-icon name="checkmark-circle" class="text-green-400"></ion-icon> Acceso de por vida al contenido</div>
                                <div class="flex items-center gap-2"><ion-icon name="checkmark-circle" class="text-green-400"></ion-icon> {{ $courses->count() }} cursos incluidos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="max-w-6xl mx-auto px-6 py-12">
        <h2 class="text-2xl font-bold text-white mb-2">Cursos incluidos en el paquete</h2>
        <p class="text-gray-500 text-sm mb-8">Al comprar este paquete obtienes acceso completo a todos los siguientes cursos.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <a href="{{ route('courses.show', $course->slug) }}"
                    class="bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/40 transition-all group">
                    <div class="h-36 bg-dark-bg overflow-hidden">
                        @if($course->thumbnail_url)
                            <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-dark-panel to-dark-bg">
                                <ion-icon name="play-circle" class="text-5xl text-gray-700"></ion-icon>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-white text-sm line-clamp-2 mb-2">{{ $course->title }}</h3>
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>{{ $course->category->name ?? '' }}</span>
                            <span class="text-gold-400 font-bold">
                                @if($course->display_price > 0) {{ \App\Support\CurrencyManager::formatConverted($course->display_price) }} @else Gratis @endif
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
