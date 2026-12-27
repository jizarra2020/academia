    <nav class="flex gap-6 min-w-max" id="tabs-nav">
        <button onclick="switchTab('resources')" id="tab-btn-resources" class="tab-active py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2">
            <ion-icon name="list-outline" class="text-lg"></ion-icon> Listado
        </button>
        <button onclick="switchTab('types')" id="tab-btn-types" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2">
            <ion-icon name="cube-outline" class="text-lg"></ion-icon> Tipos
        </button>
        <button onclick="switchTab('categories')" id="tab-btn-categories" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2">
            <ion-icon name="pricetags-outline" class="text-lg"></ion-icon> Categorías
        </button>
        <button onclick="switchTab('usages')" id="tab-btn-usages" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2">
            <ion-icon name="briefcase-outline" class="text-lg"></ion-icon> Usos
        </button>
        <button onclick="switchTab('licenses')" id="tab-btn-licenses" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2">
            <ion-icon name="shield-checkmark-outline" class="text-lg"></ion-icon> Licencias
        </button>
    </nav>
