@extends('layouts.partner')

@section('title', 'Mis Paquetes')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Paquetes</h1>
            <p class="text-gray-400 text-sm">Agrupa cursos y véndelos juntos.</p>
        </div>
        <button onclick="openCreatePackageModal()"
            class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
            <ion-icon name="add-circle"></ion-icon>
            Crear Nuevo Paquete
        </button>
    </div>


    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-dark-card border border-dark-border p-4 rounded-xl">
        <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
            @php
                $statusOptions = [
                    null        => ['label' => 'Todos',       'count' => $counts['all']],
                    'published' => ['label' => 'Publicados',  'count' => $counts['published']],
                    'draft'     => ['label' => 'Borradores',  'count' => $counts['draft']],
                    'pending'   => ['label' => 'En Revisión', 'count' => $counts['pending']],
                    'rejected'  => ['label' => 'Rechazados',  'count' => $counts['rejected']],
                ];
            @endphp
            @foreach($statusOptions as $value => $opt)
                <a href="{{ route('partner.packages.index', $value ? ['status' => $value] : []) }}"
                   class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ $statusFilter == $value ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">
                    {{ $opt['label'] }} ({{ $opt['count'] }})
                </a>
            @endforeach
        </div>
    </div>


    @if($packages->isEmpty())

        <div onclick="openCreatePackageModal()"
            class="group border-2 border-dashed border-dark-border rounded-xl flex flex-col items-center justify-center p-8 cursor-pointer hover:border-gold-400 hover:bg-dark-card/30 transition-all min-h-[300px]">
            <div class="w-16 h-16 rounded-full bg-dark-card border border-dark-border flex items-center justify-center mb-4 group-hover:scale-110 transition-transform group-hover:border-gold-400">
                <ion-icon name="cube-outline" class="text-3xl text-gray-400 group-hover:text-gold-400 transition-colors"></ion-icon>
            </div>
            <h3 class="font-bold text-gray-400 group-hover:text-white transition-colors">Sin paquetes aún</h3>
            <p class="text-xs text-gray-600 mt-2 text-center group-hover:text-gray-400">Haz clic para crear tu primer paquete de cursos.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
            @foreach($packages as $package)
                @php $badge = $package->status_badge; @endphp
                <div class="course-card group bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all hover:shadow-xl hover:shadow-gold-400/5">
                    <div class="relative aspect-video overflow-hidden">
                        @if($package->image_url)
                            <img src="{{ $package->image_url }}" alt="{{ $package->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-dark-hover to-dark-bg flex items-center justify-center">
                                <ion-icon name="cube-outline" class="text-5xl text-gray-600"></ion-icon>
                            </div>
                        @endif
                        <div class="absolute top-3 right-3 {{ $badge['bg'] }} {{ $badge['text_color'] }} text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">{{ $badge['text'] }}</div>
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity duration-300">
                            <a href="{{ route('partner.packages.edit', $package->slug) }}"
                                class="bg-gold-400 text-black px-4 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform">
                                <ion-icon name="create-outline" class="mr-1"></ion-icon> Editar
                            </a>
                            <form action="{{ route('partner.packages.destroy', $package->slug) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar este paquete?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform delay-75">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-white text-lg mb-2 line-clamp-1 group-hover:text-gold-400 transition-colors">{{ $package->title }}</h3>
                        <div class="flex items-center gap-4 text-xs text-gray-400 mb-4">
                            <span class="flex items-center gap-1">
                                <ion-icon name="cube-outline"></ion-icon> {{ $package->courses_count }} {{ Str::plural('curso', $package->courses_count) }}
                            </span>
                            @if($package->discount_percent > 0)
                                <span class="text-green-400 font-bold">{{ $package->discount_percent }}% desc.</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-dark-border">
                            <span class="text-gold-400 font-bold text-lg">${{ number_format($package->display_price, 2) }}</span>
                            <p class="text-xs text-gray-500">{{ $package->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            @endforeach


            <div onclick="openCreatePackageModal()"
                class="group border-2 border-dashed border-dark-border rounded-xl flex flex-col items-center justify-center p-8 cursor-pointer hover:border-gold-400 hover:bg-dark-card/30 transition-all h-full min-h-[300px]">
                <div class="w-16 h-16 rounded-full bg-dark-card border border-dark-border flex items-center justify-center mb-4 group-hover:scale-110 transition-transform group-hover:border-gold-400">
                    <ion-icon name="add" class="text-3xl text-gray-400 group-hover:text-gold-400 transition-colors"></ion-icon>
                </div>
                <h3 class="font-bold text-gray-400 group-hover:text-white transition-colors">Crear Nuevo Paquete</h3>
                <p class="text-xs text-gray-600 mt-2 text-center group-hover:text-gray-400">Agrupa tus cursos y véndelos juntos.</p>
            </div>
        </div>
    @endif


    <div id="create-package-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" onclick="closeCreatePackageModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-dark-card border border-dark-border rounded-2xl p-8 w-full max-w-md shadow-2xl relative translate-y-10 opacity-0 transition-all duration-300" id="create-package-modal-panel">
                <button onclick="closeCreatePackageModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                    <ion-icon name="close" class="text-xl"></ion-icon>
                </button>
                <h2 class="text-2xl font-bold text-white mb-2">¡Crea un nuevo paquete! 📦</h2>
                <p class="text-gray-400 text-sm mb-6">Dale un nombre. Podrás agregar cursos y configurar el precio después.</p>
                <form action="{{ route('partner.packages.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre del Paquete</label>
                            <input type="text" name="title" required
                                class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors"
                                placeholder="Ej. Pack Completo de Marketing Digital..." autofocus>
                        </div>
                    </div>
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="closeCreatePackageModal()"
                            class="flex-1 py-3 rounded-xl border border-dark-border text-gray-400 font-bold hover:bg-dark-bg hover:text-white transition-all">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="flex-1 py-3 rounded-xl bg-gold-400 text-black font-bold hover:bg-gold-500 hover:scale-[1.02] transition-all shadow-lg shadow-gold-400/20">
                            Crear Paquete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-green-500 text-white px-6 py-3 rounded-lg shadow-2xl flex items-center gap-3 z-50 animate-fadeInUp">
            <ion-icon name="checkmark-circle" class="text-green-400 text-xl"></ion-icon>
            <span class="font-bold text-sm">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-white ml-2"><ion-icon name="close"></ion-icon></button>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 5000);</script>
    @endif

    <script>
        function openCreatePackageModal() {
            const modal = document.getElementById('create-package-modal');
            const panel = document.getElementById('create-package-modal-panel');
            modal.classList.remove('hidden');
            setTimeout(() => {
                panel.classList.remove('translate-y-10', 'opacity-0');
            }, 10);
        }
        function closeCreatePackageModal() {
            const modal = document.getElementById('create-package-modal');
            const panel = document.getElementById('create-package-modal-panel');
            panel.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    </script>
    <style>.animate-fadeInUp { animation: fadeInUp 0.3s ease-out; } @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }</style>
@endsection
