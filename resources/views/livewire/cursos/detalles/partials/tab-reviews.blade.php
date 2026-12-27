                    <section x-show="activeTab === 'reviews'" x-transition class="scroll-mt-32">
                        <h3 class="text-2xl font-bold text-white mb-6">Reseñas de estudiantes</h3>
                        <div class="flex flex-col md:flex-row gap-8 mb-8">
                            <div class="bg-dark-card p-8 rounded-xl border border-gray-800 text-center flex-shrink-0 md:w-48 shadow-lg">
                                <div class="text-5xl font-bold text-gold-400 mb-2">{{ number_format($reviewStats['average'], 1) }}</div>
                                <div class="flex justify-center text-gold-400 text-sm mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas {{ $i <= floor($reviewStats['average']) ? 'fa-star' : ($i - 0.5 <= $reviewStats['average'] ? 'fa-star-half-alt' : 'far fa-star') }}"></i>
                                    @endfor
                                </div>
                                <div class="text-xs text-gray-400">{{ $reviewStats['total'] }} {{ \Illuminate\Support\Str::plural('reseña', $reviewStats['total']) }}</div>
                            </div>
                            <div class="flex-grow space-y-2 justify-center flex flex-col">
                                @foreach($ratingDistribution as $rating => $data)
                                    <div class="flex items-center gap-3">
                                        <div class="w-full bg-gray-700 rounded-full h-2.5">
                                            <div class="bg-gold-400 h-2.5 rounded-full" style="width: {{ $data['percentage'] }}%"></div>
                                        </div>
                                        <div class="flex text-gold-400 text-xs gap-1 min-w-[80px]">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas {{ $i <= $rating ? 'fa-star' : 'far fa-star' }}"></i>
                                            @endfor
                                            <span class="text-gray-400 ml-1">{{ $data['percentage'] }}%</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if(session()->has('review_message'))
                            <div class="mb-6 rounded-xl border border-gold-400/30 bg-gold-400/10 px-4 py-3 text-sm text-gold-200">
                                {{ session('review_message') }}
                            </div>
                        @endif

                        <div class="bg-dark-card p-6 rounded-xl border border-gray-800 shadow-lg mb-8">
                            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between mb-4">
                                <div>
                                    <h4 class="text-lg font-bold text-white">Comparte tu experiencia</h4>
                                    <p class="text-sm text-gray-400">Las reseñas ayudan a otros estudiantes a tomar una mejor decisión.</p>
                                </div>
                                @auth
                                    @if($hasPurchasedCourse)
                                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-bold text-emerald-400">
                                            <i class="fas fa-shield-alt"></i>
                                            Estudiante verificado
                                        </span>
                                    @endif
                                @endauth
                            </div>

                            @guest
                                <div class="rounded-xl border border-gray-700 bg-gray-900/50 px-4 py-4 text-sm text-gray-300">
                                    <p class="mb-3">Inicia sesión para dejar tu reseña cuando te hayas inscrito en el curso.</p>
                                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-gold-400 px-4 py-2 font-bold text-gray-900 transition hover:bg-yellow-300">
                                        <i class="fas fa-sign-in-alt"></i>
                                        Acceder
                                    </a>
                                </div>
                            @else
                                @if($userReview)
                                    <div class="rounded-xl border px-4 py-4 text-sm {{ $userReview->status === 'pending' ? 'border-amber-500/30 bg-amber-500/10 text-amber-200' : ($userReview->status === 'approved' ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-200' : 'border-rose-500/30 bg-rose-500/10 text-rose-200') }}">
                                        <div class="flex items-center gap-2 font-bold mb-2">
                                            <i class="fas {{ $userReview->status === 'pending' ? 'fa-clock' : ($userReview->status === 'approved' ? 'fa-check-circle' : 'fa-exclamation-circle') }}"></i>
                                            <span>
                                                {{ $userReview->status === 'pending' ? 'Tu reseña está en revisión.' : ($userReview->status === 'approved' ? 'Ya publicaste una reseña.' : 'Tu reseña fue rechazada.') }}
                                            </span>
                                        </div>
                                        <p>{{ $userReview->content }}</p>
                                    </div>
                                @elseif($canReview)
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-sm font-bold text-white mb-3">Calificación</p>
                                            <div class="flex flex-wrap gap-2">
                                                @for($star = 1; $star <= 5; $star++)
                                                    <button
                                                        type="button"
                                                        wire:click="$set('reviewRating', {{ $star }})"
                                                        class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 text-sm font-bold transition-colors {{ $reviewRating === $star ? 'border-gold-400 bg-gold-400/10 text-gold-400' : 'border-gray-700 bg-gray-900/50 text-gray-300 hover:border-gold-400/40 hover:text-white' }}"
                                                    >
                                                        <i class="fas fa-star"></i>
                                                        {{ $star }}
                                                    </button>
                                                @endfor
                                            </div>
                                            @error('reviewRating')
                                                <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="course-review-content" class="block text-sm font-bold text-white mb-2">Comentario</label>
                                            <textarea
                                                id="course-review-content"
                                                wire:model.live.debounce.300ms="reviewContent"
                                                rows="5"
                                                class="w-full rounded-2xl border border-gray-700 bg-gray-900/50 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-gold-400 focus:outline-none"
                                                placeholder="Cuéntale a otros estudiantes cómo fue tu experiencia con este curso..."
                                            ></textarea>
                                            @error('reviewContent')
                                                <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <button
                                            type="button"
                                            wire:click="saveReview"
                                            wire:loading.attr="disabled"
                                            class="inline-flex items-center gap-2 rounded-xl bg-gold-400 px-5 py-3 font-bold text-gray-900 transition hover:bg-yellow-300 disabled:opacity-60"
                                        >
                                            <span wire:loading.remove wire:target="saveReview">Publicar reseña</span>
                                            <span wire:loading wire:target="saveReview">Enviando...</span>
                                        </button>
                                    </div>
                                @else
                                    <div class="rounded-xl border border-gray-700 bg-gray-900/50 px-4 py-4 text-sm text-gray-300">
                                        Solo los estudiantes inscritos pueden dejar comentarios con reseña en este curso.
                                    </div>
                                @endif
                            @endguest
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            @forelse($approvedReviews as $review)
                                <div class="bg-dark-card p-6 rounded-xl border border-gray-800 hover:border-gold-400/30 transition shadow-sm">
                                    <div class="flex justify-between items-start mb-4 gap-4">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <img src="{{ $review->user->profile_photo_url }}" alt="{{ $review->user->name }}" class="w-10 h-10 rounded-full object-cover">
                                            <div>
                                                <h5 class="text-white font-medium text-sm">{{ $review->user->name }}</h5>
                                                <span class="text-xs text-gray-500">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                                            </div>
                                        </div>
                                        <div class="text-gold-400 text-xs">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas {{ $i <= $review->rating ? 'fa-star' : 'far fa-star' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm leading-relaxed">
                                        {{ $review->content }}
                                    </p>

                                    @if($review->replies->isNotEmpty())
                                        <div class="mt-4 space-y-3 border-t border-gray-800 pt-4">
                                            @foreach($review->replies as $reply)
                                                <div class="rounded-xl border border-gray-800 bg-gray-900/50 px-4 py-3">
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <span class="text-xs font-bold text-gold-400">{{ $reply->user->name }}</span>
                                                        <span class="text-[11px] text-gray-500">{{ $reply->created_at->translatedFormat('d M Y') }}</span>
                                                    </div>
                                                    <p class="text-sm text-gray-300">{{ $reply->content }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="col-span-2 text-gray-500 text-center py-8">
                                    No hay reseñas aún. ¡Sé el primero en dejar una!
                                </div>
                            @endforelse
                        </div>
                    </section>
