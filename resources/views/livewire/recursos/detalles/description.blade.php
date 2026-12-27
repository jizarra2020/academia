                    <h3 class="text-xl font-['Poppins'] font-bold text-white mb-6 flex items-center gap-2 border-b border-gray-700 pb-4">
                        <ion-icon wire:ignore name="information-circle" class="text-[#ffc800]"></ion-icon> Descripción del Recurso
                    </h3>
                        <p class="mb-4 italic border-l-4 border-[#ffc800] pl-4 bg-[#0c0c0c]/50 py-2 rounded-r">
                            {{ $resource->short_description ?? 'Descubre este increíble recurso para tu proyecto.' }}
                        </p>
                        {!! $resource->description !!}
