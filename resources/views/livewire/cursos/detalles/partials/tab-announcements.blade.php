                    <section x-show="activeTab === 'announcements'" x-transition class="scroll-mt-32">
                        <h3 class="text-2xl font-bold text-white mb-6">Anuncios del curso</h3>
                        <div class="space-y-4">
                            @forelse($course->announcements as $announcement)
                                <div class="bg-dark-card rounded-xl p-6 border border-gray-800 shadow-lg">
                                    <div class="flex items-start justify-between gap-4 mb-3">
                                        <h4 class="text-lg font-bold text-white">{{ $announcement->title }}</h4>
                                        <span class="text-xs text-gray-500 whitespace-nowrap">{{ $announcement->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <div class="text-gray-400 text-sm leading-relaxed prose prose-invert prose-sm max-w-none">
                                        {!! $announcement->content !!}
                                    </div>
                                    <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                                        <img src="{{ $announcement->user->profile_photo_url }}" alt="{{ $announcement->user->name }}" class="w-5 h-5 rounded-full">
                                        <span>{{ $announcement->user->name }}</span>
                                        <span>•</span>
                                        <span>{{ $announcement->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-dark-card rounded-xl p-8 border border-gray-800 text-center">
                                    <i class="fas fa-megaphone text-4xl text-gray-600 mb-3"></i>
                                    <p class="text-gray-500">No hay anuncios disponibles aún.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
