<div class="space-y-6">
    <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <ion-icon wire:ignore name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar curso o instructor..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-3 w-full md:w-auto">
            <select wire:model.live="filterCategory" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                <option value="">Todas las Categorías</option>
                @foreach($parentCategories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterStatus" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                <option value="">Estado</option>
                <option value="published">Publicado</option>
                <option value="pending">Pendiente</option>
                <option value="draft">Borrador</option>
                <option value="closed">Cerrado</option>
                <option value="rejected">Rechazado</option>
            </select>
        </div>
    </div>
    
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Curso</th>
                        <th class="p-4 font-medium border-b border-dark-border">Instructor</th>
                        <th class="p-4 font-medium border-b border-dark-border">Categoría</th>
                        <th class="p-4 font-medium border-b border-dark-border">Precio</th>
                        <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Destacado</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                    @forelse($courses as $course)
                    <tr class="hover:bg-dark-hover/50 transition-colors group">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-cover bg-center flex-shrink-0" style="background-image: url('{{ $course->thumbnail_url ?? 'https://placehold.co/200x200/1e293b/white?text=No+Image' }}');"></div>
                                <div>
                                    <p class="text-white font-medium group-hover:text-gold-400 transition-colors">{{ $course->title }}</p>
                                    <p class="text-xs text-gray-500">ID: #C-{{ $course->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-[10px] font-bold">{{ $course->user->initials() }}</div>
                                <span class="text-gray-300">{{ $course->user->name }}</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="text-gray-300">{{ $course->category->name ?? 'N/A' }}</span>
                        </td>
                        <td class="p-4 font-bold text-white">${{ $course->price }}</td>
                        <td class="p-4">
                            @if($course->status === 'published')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Publicado</span>
                            @elseif($course->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Pendiente</span>
                            @elseif($course->status === 'draft')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-500/10 text-gray-500 border border-gray-500/20">Borrador</span>
                            @elseif($course->status === 'closed')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-500/10 text-slate-400 border border-slate-500/20">Cerrado</span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">Rechazado</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <button wire:click="toggleFeatured({{ $course->id }})" class="p-2 rounded-lg transition-colors {{ $course->is_featured ? 'bg-gold-400/20 text-gold-400' : 'bg-dark-bg text-gray-400 hover:text-gold-400 hover:bg-gold-400/10' }}" title="{{ $course->is_featured ? 'Quitar destacado' : 'Marcar como destacado' }}">
                                <ion-icon wire:ignore name="{{ $course->is_featured ? 'star' : 'star-outline' }}"></ion-icon>
                            </button>
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('partner.courses.edit', $course->slug) }}" class="p-2 bg-dark-bg hover:bg-blue-500/20 text-gray-400 hover:text-blue-400 rounded-lg transition-colors" title="Editar Curso">
                                    <ion-icon wire:ignore name="create-outline"></ion-icon>
                                </a>
                                <a href="{{ route('courses.show', $course->slug) }}" target="_blank" class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Ver Curso">
                                    <ion-icon wire:ignore name="eye-outline"></ion-icon>
                                </a>
                                @if($course->status !== 'published')
                                <button wire:click="updateCourseStatus({{ $course->id }}, 'published')" class="p-2 bg-dark-bg hover:bg-green-500/20 text-gray-400 hover:text-green-500 rounded-lg transition-colors" title="Aprobar / Publicar">
                                    <ion-icon wire:ignore name="checkmark-circle-outline"></ion-icon>
                                </button>
                                @endif
                                @if($course->status !== 'rejected')
                                <button wire:click="updateCourseStatus({{ $course->id }}, 'rejected')" wire:confirm="¿Estás seguro de rechazar este curso?" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Rechazar">
                                    <ion-icon wire:ignore name="close-circle-outline"></ion-icon>
                                </button>
                                @endif
                                @if(auth()->user()->hasRole('super-admin'))
                                <button wire:click="deleteCourse({{ $course->id }})" wire:confirm="¿Eliminar curso permanentemente?" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                    <ion-icon wire:ignore name="trash-outline"></ion-icon>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">No hay cursos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($courses->hasPages())
        <div class="p-4 border-t border-dark-border bg-dark-bg/50">
            {{ $courses->links() }}
        </div>
        @endif
    </div>
</div>
