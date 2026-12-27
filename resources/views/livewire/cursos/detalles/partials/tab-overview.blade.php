                    <section x-show="activeTab === 'overview'" x-transition class="scroll-mt-32">
                        <div class="bg-dark-card rounded-xl p-6 border border-gray-800 shadow-lg">
                            <h3 class="text-xl font-bold text-white mb-4">Lo que aprenderás</h3>
                            <div class="grid md:grid-cols-2 gap-4 mb-6">
                                @if($course->learning_points && is_array($course->learning_points))
                                    @foreach($course->learning_points as $point)
                                        <div class="flex items-start gap-3">
                                            <i class="fas fa-check text-gold-400 mt-1"></i>
                                            <span class="text-gray-300">{{ $point }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-gray-500 col-span-2">No hay puntos de aprendizaje definidos.</p>
                                @endif
                            </div>
                            <h3 class="text-xl font-bold text-white mb-4">Descripción</h3>
                            <div class="course-description text-gray-400 leading-relaxed max-w-none">
                                {!! $course->description !!}
                            </div>

                            @if($course->requirements && is_array($course->requirements) && count($course->requirements) > 0)
                                <h3 class="text-xl font-bold text-white mb-4 mt-6">Requisitos</h3>
                                <ul class="space-y-2">
                                    @foreach($course->requirements as $req)
                                        <li class="flex items-start gap-3">
                                            <i class="fas fa-circle text-gold-400 mt-2 text-xs"></i>
                                            <span class="text-gray-300">{{ $req }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </section>
