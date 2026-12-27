    <aside id="sidebar-mini" class="w-20 bg-dark-bg border-r border-dark-border flex flex-col items-center py-6 z-20 hidden md:flex">
        <a href="{{ route('partner.dashboard') }}" class="w-10 h-10 bg-black rounded-xl flex items-center justify-center text-black font-bold text-xl mb-8 hover:scale-110 transition-transform overflow-hidden border border-dark-border">
        <img src="{{ $faviconUrl }}" alt="{{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}" class="w-full h-full object-cover">
    </a>
    <nav class="flex-1 space-y-4 w-full flex flex-col items-center">
        <a href="{{ route('partner.courses.index') }}" class="w-10 h-10 rounded-lg flex items-center justify-center text-gold-400 bg-gold-400/10 transition-colors" title="Volver a mis cursos">
            <ion-icon name="arrow-back" class="text-xl"></ion-icon>
        </a>
        <div class="w-8 h-px bg-dark-border my-2"></div>
        <button @click="activeTab = 'general'" id="tab-general" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all relative" x-bind:class="activeTab === 'general' ? 'bg-gold-400 text-black active-tab-indicator' : 'text-gray-500 hover:bg-dark-hover hover:text-white'">
            <ion-icon name="settings-outline" class="text-xl"></ion-icon>
        </button>
        <button @click="activeTab = 'curriculum'" id="tab-curriculum" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all relative" x-bind:class="activeTab === 'curriculum' ? 'bg-gold-400 text-black active-tab-indicator' : 'text-gray-500 hover:bg-dark-hover hover:text-white'">
            <ion-icon name="list-outline" class="text-xl"></ion-icon>
        </button>
        <button @click="activeTab = 'pricing'" id="tab-pricing" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all relative" x-bind:class="activeTab === 'pricing' ? 'bg-gold-400 text-black active-tab-indicator' : 'text-gray-500 hover:bg-dark-hover hover:text-white'">
            <ion-icon name="pricetag-outline" class="text-xl"></ion-icon>
        </button>
        <button @click="activeTab = 'manual-access'" id="tab-manual-access" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all relative" x-bind:class="activeTab === 'manual-access' ? 'bg-gold-400 text-black active-tab-indicator' : 'text-gray-500 hover:bg-dark-hover hover:text-white'">
            <ion-icon name="people-outline" class="text-xl"></ion-icon>
        </button>
        <button @click="activeTab = 'announcements'" id="tab-announcements" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all relative" x-bind:class="activeTab === 'announcements' ? 'bg-gold-400 text-black active-tab-indicator' : 'text-gray-500 hover:bg-dark-hover hover:text-white'">
            <ion-icon name="megaphone-outline" class="text-xl"></ion-icon>
        </button>
        <button @click="activeTab = 'marketing'" id="tab-marketing" class="editor-tab w-10 h-10 rounded-lg flex items-center justify-center transition-all relative" x-bind:class="activeTab === 'marketing' ? 'bg-gold-400 text-black active-tab-indicator' : 'text-gray-500 hover:bg-dark-hover hover:text-white'">
            <ion-icon name="mail-outline" class="text-xl"></ion-icon>
        </button>
    </nav>
    <button class="w-10 h-10 rounded-full overflow-hidden border border-gray-600 mt-auto">
         <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
    </button>
</aside>
