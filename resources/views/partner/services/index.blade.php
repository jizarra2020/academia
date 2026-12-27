@extends('layouts.partner')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Servicios</h1>
            <p class="text-gray-400 text-sm">Gestiona tus servicios profesionales y freelance.</p>
        </div>
        <button onclick="openCreateServiceModal()" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
            <ion-icon name="add-circle"></ion-icon>
            Crear Nuevo Servicio
        </button>
    </div>
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-dark-card border border-dark-border p-4 rounded-xl">
        <div class="relative w-full sm:w-auto">
            <ion-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" id="search-input" placeholder="Buscar servicio..." class="w-full sm:w-64 pl-10 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
            <button class="category-filter px-4 py-2 text-xs font-bold bg-dark-bg border border-gold-400 text-gold-400 rounded-lg whitespace-nowrap" data-category="all">Todos ({{ $services->total() }})</button>
            @foreach($categories as $category)
                @if($category->children->count() > 0)

                    <span class="flex items-center text-[10px] text-gray-600 uppercase font-bold px-2 whitespace-nowrap">{{ $category->name }}:</span>
                    @foreach($category->children as $child)
                        <button class="category-filter px-4 py-2 text-xs font-bold bg-dark-bg border border-dark-border text-gray-400 hover:text-white rounded-lg whitespace-nowrap transition-colors" data-category="{{ $child->id }}">{{ $child->name }}</button>
                    @endforeach
                @else

                    <button class="category-filter px-4 py-2 text-xs font-bold bg-dark-bg border border-dark-border text-gray-400 hover:text-white rounded-lg whitespace-nowrap transition-colors" data-category="{{ $category->id }}">{{ $category->name }}</button>
                @endif
            @endforeach
        </div>
    </div>
    <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
        @forelse($services as $service)
        <div class="service-card group bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all hover:shadow-xl hover:shadow-gold-400/5 cursor-pointer"
             data-category="{{ $service->category_id }}"
             data-title="{{ strtolower($service->title) }}"
             onclick="window.location.href='{{ route('partner.services.edit', $service->slug) }}'">
            <div class="relative h-48 bg-gray-800 overflow-hidden">
                @if($service->image_url)
                <img src="{{ $service->image_url }}" class="cover-img w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                @else
                <div class="w-full h-full flex items-center justify-center bg-dark-panel">
                    <ion-icon name="briefcase" class="text-5xl text-gray-600"></ion-icon>
                </div>
                @endif
                <div class="absolute top-3 left-3">
                    <span class="bg-black/70 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded shadow-lg border border-gray-700">{{ $service->category->name ?? 'Sin categoría' }}</span>
                </div>
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                    <span class="bg-gold-400 text-black px-4 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform">Editar Servicio</span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="font-bold text-white text-lg mb-2 line-clamp-2 group-hover:text-gold-400 transition-colors">{{ $service->title }}</h3>
                <div class="flex items-center gap-4 text-xs text-gray-400 mb-4">
                    <span class="flex items-center gap-1"><ion-icon name="time"></ion-icon> {{ $service->delivery_time ?? 'Sin definir' }}</span>
                    <span class="flex items-center gap-1"><ion-icon name="star" class="text-gold-400"></ion-icon> 5.0</span>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-dark-border">
                    <span class="text-xs text-{{ $service->status_badge['color'] }}-400 bg-{{ $service->status_badge['color'] }}-400/10 px-2 py-1 rounded border border-{{ $service->status_badge['color'] }}-400/20">{{ $service->status_badge['text'] }}</span>
                    <div class="text-right">
                        <span class="text-[10px] text-gray-500 block">Desde</span>
                        <span class="text-white font-bold">${{ number_format($service->price, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-16 text-center">
            <div class="w-20 h-20 rounded-full bg-dark-card border border-dark-border flex items-center justify-center mb-4">
                <ion-icon name="briefcase-outline" class="text-4xl text-gray-600"></ion-icon>
            </div>
            <h3 class="text-lg font-bold text-gray-400 mb-2">Aún no tienes servicios</h3>
            <p class="text-gray-600 mb-4 text-sm">Crea tu primer servicio y empieza a vender.</p>
            <button onclick="openCreateServiceModal()" class="mt-4 px-4 py-2 bg-gold-400 text-black rounded-lg font-bold text-sm hover:bg-gold-500 transition-colors">
                Crear mi Primer Servicio
            </button>
        </div>
        @endforelse

        @if($services->count() > 0)
        <div onclick="openCreateServiceModal()" class="group border-2 border-dashed border-dark-border rounded-xl flex flex-col items-center justify-center p-8 cursor-pointer hover:border-gold-400 hover:bg-dark-card/30 transition-all h-full min-h-[350px]">
            <div class="w-16 h-16 rounded-full bg-dark-card border border-dark-border flex items-center justify-center mb-4 group-hover:scale-110 transition-transform group-hover:border-gold-400">
                <ion-icon name="add" class="text-3xl text-gray-400 group-hover:text-gold-400 transition-colors"></ion-icon>
            </div>
            <h3 class="font-bold text-gray-400 group-hover:text-white transition-colors">Crear Nuevo Servicio</h3>
            <p class="text-xs text-gray-600 mt-2 text-center group-hover:text-gray-400">Ofrece tus habilidades o productos digitales.</p>
        </div>
        @endif
    </div>

    @if($services->hasPages())
    <div class="mt-8">
        {{ $services->links() }}
    </div>
    @endif


    <div id="create-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" onclick="closeCreateServiceModal()"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-dark-card border border-dark-border rounded-2xl p-8 w-full max-w-md shadow-2xl relative translate-y-10 opacity-0 transition-all duration-300" id="create-modal-panel">
                <button onclick="closeCreateServiceModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white"><ion-icon name="close" class="text-xl"></ion-icon></button>
                <div class="w-12 h-12 bg-gold-400/10 rounded-full flex items-center justify-center text-gold-400 mb-4">
                    <ion-icon name="briefcase" class="text-2xl"></ion-icon>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">Nuevo Servicio</h2>
                <p class="text-gray-400 text-sm mb-6">Comienza definiendo lo esencial de tu servicio.</p>
                <form id="create-service-form" action="{{ route('partner.services.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Título del Servicio</label>
                            <input type="text" name="title" id="create-title" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej. Diseño de Logo Minimalista..." autofocus>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Categoría Principal</label>
                            <select name="category_id" id="create-category" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors appearance-none cursor-pointer">
                                <option value="">Selecciona una categoría</option>
                                @foreach($categories as $category)
                                    @if($category->children->count() > 0)

                                        <optgroup label="{{ $category->name }}">
                                            @foreach($category->children as $child)
                                                <option value="{{ $child->id }}">{{ $child->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @else

                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="closeCreateServiceModal()" class="flex-1 py-3 rounded-xl border border-dark-border text-gray-400 font-bold hover:bg-dark-bg hover:text-white transition-all">Cancelar</button>
                        <button type="submit" id="create-submit-btn" class="flex-1 py-3 rounded-xl bg-gold-400 text-black font-bold hover:bg-gold-500 hover:scale-[1.02] transition-all shadow-lg shadow-gold-400/20">Crear Servicio</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openCreateServiceModal() {
            const modal = document.getElementById('create-modal');
            const panel = document.getElementById('create-modal-panel');
            modal.classList.remove('hidden');
            setTimeout(() => {
                panel.classList.remove('translate-y-10', 'opacity-0');
            }, 10);
            document.getElementById('create-title').focus();
        }

        function closeCreateServiceModal() {
            const modal = document.getElementById('create-modal');
            const panel = document.getElementById('create-modal-panel');
            panel.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Search functionality
        document.getElementById('search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.service-card');

            cards.forEach(card => {
                const title = card.dataset.title;
                if (title.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Category filter
        document.querySelectorAll('.category-filter').forEach(btn => {
            btn.addEventListener('click', function() {
                const category = this.dataset.category;
                const cards = document.querySelectorAll('.service-card');

                // Update button styles
                document.querySelectorAll('.category-filter').forEach(b => {
                    b.classList.remove('border-gold-400', 'text-gold-400');
                    b.classList.add('border-dark-border', 'text-gray-400');
                });
                this.classList.remove('border-dark-border', 'text-gray-400');
                this.classList.add('border-gold-400', 'text-gold-400');

                // Filter cards
                cards.forEach(card => {
                    if (category === 'all' || card.dataset.category === category) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Form submission
        document.getElementById('create-service-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const btn = document.getElementById('create-submit-btn');
            const originalText = btn.textContent;
            btn.textContent = 'Creando...';
            btn.disabled = true;

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.edit_url) {
                    window.location.href = data.edit_url;
                } else {
                    throw new Error(data.error || 'Error al crear el servicio');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(error.message || 'Error al crear el servicio');
                btn.textContent = originalText;
                btn.disabled = false;
            });
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCreateServiceModal();
            }
        });
    </script>
@endsection
