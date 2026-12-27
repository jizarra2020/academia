                @if($activeTab === 'announcements')
                    <div class="space-y-6">
                        <div class="space-y-4">
                            @forelse($course->announcements as $announcement)
                                <div class="bg-dark-surface rounded-xl p-6 border border-dark-border shadow-sm">
                                    <div class="flex items-start justify-between gap-4 mb-3">
                                        <h4 class="text-lg font-bold text-white">{{ $announcement->title }}</h4>
                                        <span class="text-xs text-slate-500 whitespace-nowrap">{{ $announcement->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <div class="text-slate-400 text-sm leading-relaxed prose prose-invert prose-sm max-w-none">
                                        {!! $announcement->content !!}
                                    </div>
                                    <div class="mt-4 flex items-center gap-2 text-xs text-slate-500">
                                        <img src="{{ $announcement->user->profile_photo_url }}" alt="{{ $announcement->user->name }}" class="w-5 h-5 rounded-full">
                                        <span>{{ $announcement->user->name }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $announcement->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-dark-surface rounded-xl p-8 border border-dark-border text-center">
                                    <ion-icon wire:ignore name="megaphone-outline" class="text-4xl text-slate-600 mb-3"></ion-icon>
                                    <p class="text-slate-500">No hay anuncios disponibles aún.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
