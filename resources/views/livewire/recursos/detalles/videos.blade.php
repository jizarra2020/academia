                        @if($resource->videos && $resource->videos->count() > 0)
                        <div class="mt-8 pt-6 border-t border-gray-700">
                            <h4 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                                <ion-icon wire:ignore name="videocam" class="text-[#ffc800]"></ion-icon>
                                Videos / Tutoriales
                            </h4>
                            <div class="space-y-4">
                                @foreach($resource->videos as $video)
                                <div class="bg-[#0c0c0c]/50 rounded-xl p-4 border border-gray-700/50">
                                    <p class="text-white font-medium text-sm mb-3">{{ $video->title }}</p>
                                    <div class="aspect-video w-full bg-black rounded-lg overflow-hidden">
                                        @if($video->isDirectVideo())

                                            <video controls class="w-full h-full" preload="metadata">
                                                <source src="{{ $video->embed_url }}" type="video/mp4">
                                                Tu navegador no soporta el elemento de video.
                                            </video>
                                        @else

                                            <iframe
                                                src="{{ $video->embed_url }}"
                                                loading="lazy"
                                                class="w-full h-full"
                                                allow="accelerometer;gyroscope;autoplay;encrypted-media;picture-in-picture;"
                                                allowfullscreen="true"></iframe>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
