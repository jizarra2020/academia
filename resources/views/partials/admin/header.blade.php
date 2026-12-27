<header class="glass-effect h-16 flex items-center justify-between px-4 lg:px-8 z-40 fixed top-0 right-0 left-0 lg:left-64 border-b border-dark-border transition-all duration-300">
    <div class="flex items-center gap-4">
        <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="lg:hidden text-white text-2xl">
            <ion-icon name="menu-outline"></ion-icon>
        </button>
        <div class="hidden md:block">
            <h2 class="text-white font-bold text-lg">Resumen General</h2>
            <p class="text-xs text-gray-500">Bienvenido de nuevo, aquí está lo que sucede hoy.</p>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('home') }}" target="_blank" class="p-2 text-gray-400 hover:text-gold-400 transition-colors rounded-lg hover:bg-dark-hover" title="Ver sitio público">
            <ion-icon name="globe-outline" class="text-xl"></ion-icon>
        </a>
        <div class="relative" id="notification-container">
            <button onclick="toggleNotifications(event)" class="relative p-2 text-gray-400 hover:text-white transition-colors rounded-lg hover:bg-dark-hover">
                <ion-icon name="notifications-outline" class="text-xl"></ion-icon>
                <span id="notification-badge" class="hidden absolute top-1 right-1 w-5 h-5 bg-red-500 rounded-full text-[10px] font-bold text-white flex items-center justify-center border-2 border-dark-bg">0</span>
            </button>
            <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-dark-card border border-dark-border rounded-xl shadow-2xl z-50 transform origin-top-right transition-all overflow-hidden">
                <div class="flex items-center justify-between p-4 border-b border-dark-border">
                    <h3 class="text-sm font-bold text-white">Notificaciones</h3>
                    <button onclick="markAllAsRead()" class="text-xs text-gold-400 hover:text-gold-300 font-medium">Marcar todas</button>
                </div>
                <div id="notification-list" class="max-h-80 overflow-y-auto divide-y divide-dark-border">
                    <div class="p-8 text-center">
                        <ion-icon name="reload-outline" class="text-2xl text-gray-600 animate-spin"></ion-icon>
                    </div>
                </div>
                <div class="p-3 border-t border-dark-border bg-dark-bg/50">
                    <a href="{{ route('admin.notifications.index') }}" class="flex items-center justify-center gap-2 text-sm text-gray-400 hover:text-white font-medium transition-colors">
                        <ion-icon name="list-outline"></ion-icon>
                        Ver todas las notificaciones
                    </a>
                </div>
            </div>
        </div>
        <div class="relative ml-2" id="profile-menu-container">
            <button onclick="toggleProfileMenu(event)" class="flex items-center gap-3 border-l border-dark-border pl-4 focus:outline-none group">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-white group-hover:text-gold-400 transition-colors">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-gray-500">{{ ucfirst(auth()->user()->roles->first()?->name ?? 'Usuario') }}</p>
                </div>
                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-lg border border-dark-border group-hover:border-gold-400 transition-all object-cover">
                <ion-icon name="chevron-down-outline" class="text-xs text-gray-500 group-hover:text-white transition-colors"></ion-icon>
            </button>
            <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-dark-card border border-dark-border rounded-lg shadow-xl z-50 transform origin-top-right transition-all">
                <div class="py-1">
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors">
                        <ion-icon name="person-outline"></ion-icon>
                        Editar perfil
                    </a>
                    <div class="border-t border-dark-border my-1"></div>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" class="hidden">
                        @csrf
                    </form>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-2 px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                        <ion-icon name="log-out-outline"></ion-icon>
                        Cerrar sesión
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
<script>
let notificationsOpen = false;
function toggleNotifications(e) {
    e.stopPropagation();
    const dropdown = document.getElementById('notification-dropdown');
    notificationsOpen = !notificationsOpen;
    if (notificationsOpen) {
        dropdown.classList.remove('hidden');
        loadNotifications();
    } else {
        dropdown.classList.add('hidden');
    }
}
function loadNotifications() {
    fetch('{{ route("admin.notifications.latest") }}')
        .then(res => res.json())
        .then(data => {
            updateBadge(data.unread_count);
            renderNotifications(data.notifications);
        })
        .catch(() => {
            document.getElementById('notification-list').innerHTML = '<div class="p-4 text-center text-gray-500 text-sm">Error al cargar</div>';
        });
}
function updateBadge(count) {
    const badge = document.getElementById('notification-badge');
    if (count > 0) {
        badge.textContent = count > 9 ? '9+' : count;
        badge.classList.remove('hidden');
        badge.classList.add('flex');
    } else {
        badge.classList.add('hidden');
        badge.classList.remove('flex');
    }
}
function renderNotifications(notifications) {
    const list = document.getElementById('notification-list');
    if (notifications.length === 0) {
        list.innerHTML = '<div class="p-8 text-center"><ion-icon name="notifications-off-outline" class="text-3xl text-gray-600 mb-2"></ion-icon><p class="text-sm text-gray-500">Sin notificaciones</p></div>';
        return;
    }
    list.innerHTML = notifications.map(n => `
        <div class="p-3 hover:bg-dark-hover/50 transition-colors cursor-pointer ${!n.read_at ? 'bg-dark-hover/30' : ''}" onclick="markAsRead('${n.id}')">
            <div class="flex items-start gap-3">
                <div class="p-2 bg-${n.color}-500/10 rounded-lg text-${n.color}-400 shrink-0">
                    <ion-icon name="${n.icon}" class="text-lg"></ion-icon>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white font-medium truncate">${n.data.title || n.type}</p>
                    <p class="text-xs text-gray-400 truncate mt-0.5">${n.data.message || n.data.body || ''}</p>
                    <p class="text-xs text-gray-500 mt-1">${n.created_at}</p>
                </div>
                ${!n.read_at ? '<span class="w-2 h-2 rounded-full bg-gold-400 shrink-0 mt-2"></span>' : ''}
            </div>
        </div>
    `).join('');
}
function markAsRead(id) {
    fetch(`/admin/notificaciones/${id}/read`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'}
    }).then(() => loadNotifications());
}
function markAllAsRead() {
    fetch('{{ route("admin.notifications.read-all") }}', {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'}
    }).then(() => loadNotifications());
}
document.addEventListener('click', function(e) {
    const container = document.getElementById('notification-container');
    if (!container.contains(e.target)) {
        document.getElementById('notification-dropdown').classList.add('hidden');
        notificationsOpen = false;
    }
});
document.addEventListener('DOMContentLoaded', function() {
    fetch('{{ route("admin.notifications.count") }}')
        .then(res => res.json())
        .then(data => updateBadge(data.count));
});
</script>
