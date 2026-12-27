<div class="w-full bg-slate-900 relative shadow-lg p-6 sm:p-12" data-lesson-id="{{ $currentLesson?->id }}">
    <div class="max-w-4xl mx-auto bg-slate-800 rounded-2xl overflow-hidden shadow-2xl border border-slate-700">
        @if($isLessonLocked)
            
            <div class="p-8 text-center bg-gradient-to-b from-slate-800 to-black">
                <div class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <ion-icon wire:ignore name="lock-closed" class="text-5xl text-orange-400"></ion-icon>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3">Descarga Bloqueada</h3>
                <p class="text-slate-400 mb-6">
                    Debes inscribirte al curso o adquirir un plan superior para descargar este material.
                </p>
                @if($lockedLessonInfo)
                    @if($lockedLessonInfo['main_plan'])
                        <a href="{{ route('courses.show', $course->slug) }}"
                           class="inline-block bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 px-8 rounded-xl transition-colors">
                            <ion-icon name="star" class="mr-2"></ion-icon>
                            Obtener {{ $lockedLessonInfo['main_plan']['name'] ?? 'Plan' }}
                        </a>
                    @endif
                @endif
            </div>
        @else
            
            <div class="flex flex-col md:flex-row">
                
                @if($currentLesson->download_type === 'library' && $currentLesson->downloadResource)
                    @php
                        $resource = $currentLesson->downloadResource;
                        $isPaid = (float)$resource->price > 0;
                    @endphp
                    
                    
                    @if($resource->image_url)
                        <div class="md:w-1/3 bg-slate-900 flex-shrink-0">
                            <img src="{{ $resource->image_url }}" alt="{{ $resource->title }}" class="w-full h-full object-cover aspect-video md:aspect-auto">
                        </div>
                    @else
                        <div class="md:w-1/3 bg-slate-900 flex-shrink-0 flex items-center justify-center p-8">
                            <ion-icon wire:ignore name="cube" class="text-6xl text-slate-700"></ion-icon>
                        </div>
                    @endif

                    <div class="p-8 md:w-2/3 flex flex-col justify-center">
                        <div class="mb-2">
                            <span class="bg-gold-400/20 text-gold-400 text-xs font-bold px-3 py-1 rounded-full border border-gold-400/30">
                                Recurso Descargable
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">{{ $resource->title }}</h2>
                        <p class="text-slate-400 mb-8 line-clamp-3">
                            {{ strip_tags($resource->description) }}
                        </p>

                        <div class="flex flex-wrap items-center gap-4 mt-auto">
                            @if($isPaid && $currentLesson->download_mode === 'recommendation')
                                <a href="{{ route('resources.show', $resource->slug) }}" target="_blank" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 px-6 rounded-xl transition-colors flex items-center gap-2">
                                    <ion-icon wire:ignore name="cart"></ion-icon>
                                    Obtener el recurso
                                </a>
                                <span class="text-slate-400 text-sm">Este recurso se adquiere por separado.</span>
                            @else
                                
                                @if($currentLesson->download_mode !== 'recommendation' && count($resource->files) > 0)
                                    <div class="w-full">
                                        <div class="mb-4"><span class="text-green-400 text-sm flex items-center gap-1 font-bold">
                                            <ion-icon wire:ignore name="checkmark-circle"></ion-icon> Incluido con el curso
                                        </span></div>
                                        <div class="space-y-3 max-w-sm">
                                            @foreach($resource->files as $file)
                                                <a href="{{ route('download.initiate', ['fileId' => $file->id]) }}" target="_blank" class="block w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-4 rounded-xl transition-colors flex items-center justify-between group">
                                                    <span class="flex items-center gap-3">
                                                        <ion-icon wire:ignore name="download"></ion-icon>
                                                        Descargar {{ $file->file_name }}
                                                    </span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ route('resources.show', $resource->slug) }}" target="_blank" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-6 rounded-xl transition-colors flex items-center gap-2">
                                        <ion-icon wire:ignore name="link"></ion-icon>
                                        Acceder al Recurso
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>

                @else
                    
                    <div class="p-12 w-full flex flex-col items-center justify-center text-center">
                        <div class="w-24 h-24 bg-blue-500/10 rounded-full flex items-center justify-center mb-6">
                            <ion-icon wire:ignore name="cloud-download" class="text-6xl text-blue-500"></ion-icon>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-4">{{ $currentLesson->title }}</h2>
                        
                        @if($currentLesson->description)
                            <div class="text-slate-400 mb-8 max-w-lg prose prose-invert prose-sm">
                                {!! $currentLesson->description !!}
                            </div>
                        @endif

                        @if($currentLesson->download_url)
                            <a href="{{ $currentLesson->download_url }}" target="_blank" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 px-8 rounded-xl transition-colors flex items-center gap-3 text-lg">
                                <ion-icon wire:ignore name="download"></ion-icon>
                                Descargar Archivo
                            </a>
                        @else
                            <p class="text-slate-500 italic">El archivo de descarga no está configurado correctamente.</p>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
