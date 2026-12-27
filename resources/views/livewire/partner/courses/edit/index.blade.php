@php
    $user = auth()->user();
    $statusBadge = $course->status_badge;
    
    $favicon = \App\Models\Setting::get('site_favicon');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
    $faviconUrl = $favicon
        ? ($bunnyActive && $pullZone ? $pullZone . '/' . ltrim($favicon, '/') : asset('storage/' . $favicon))
        : asset('assets/images/favicon.png');
@endphp

<div class="flex h-screen w-full bg-dark-bg overflow-hidden" x-data="{ activeTab: 'general', statusDropdownOpen: false }" @click="statusDropdownOpen = false">
    @include('livewire.partner.courses.edit.partials.sidebar')

    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-dark-bg">
        @include('livewire.partner.courses.edit.partials.header')
        
        <main class="flex-1 overflow-y-auto overflow-x-hidden p-6 relative">
            @if ($errors->any())
                <div class="max-w-4xl mx-auto mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-lg text-red-400 text-sm">
                    <div class="font-bold flex items-center gap-2 mb-2">
                        <ion-icon name="alert-circle"></ion-icon> Por favor, corrige los siguientes errores:
                    </div>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('livewire.partner.courses.edit.partials.general')
            
            @include('livewire.partner.courses.edit.partials.pricing')

            <div id="view-curriculum" class="animate-fade-in" x-show="activeTab === 'curriculum'" x-cloak wire:ignore.self>
                <livewire:partner.courses.edit.curriculum :course="$course" />
            </div>

            <div id="view-manual-access" class="animate-fade-in" x-show="activeTab === 'manual-access'" x-cloak wire:ignore.self>
                <livewire:partner.courses.edit.manual-access :course="$course" />
            </div>

            <div id="view-announcements" class="animate-fade-in" x-show="activeTab === 'announcements'" x-cloak wire:ignore.self>
                <livewire:partner.courses.edit.announcements :course="$course" />
            </div>

            <div id="view-marketing" class="animate-fade-in" x-show="activeTab === 'marketing'" x-cloak wire:ignore.self>
                <livewire:partner.courses.edit.marketing :course="$course" />
            </div>
        </main>
    </div>

    <div wire:ignore>
    </div>

    <div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl transform translate-y-20 opacity-0 transition-all duration-300 flex items-center gap-3 z-50 pointer-events-none">
        <ion-icon name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
        <span class="font-bold text-sm" id="toast-message">Cambios guardados correctamente</span>
    </div>

    @include('livewire.partner.courses.edit.partials.scripts')

</div>
