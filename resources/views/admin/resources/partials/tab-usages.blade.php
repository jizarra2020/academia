
<div id="tab-usages" class="space-y-6 hidden animate-fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-bold text-white">Tipos de Uso</h2>
        <button onclick="openModal('modal-usage')" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
            <ion-icon name="add-circle-outline" class="text-lg"></ion-icon> Nuevo Uso
        </button>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                    <th class="p-4 font-medium border-b border-dark-border">Nombre</th>
                    <th class="p-4 font-medium border-b border-dark-border">Descripción</th>
                    <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-dark-border">
                @foreach($usages as $usage)
                <tr class="hover:bg-dark-hover/50 transition-colors">
                    <td class="p-4 font-bold text-white">{{ $usage->name }}</td>
                    <td class="p-4 text-gray-400">{{ $usage->description }}</td>
                    <td class="p-4 text-center flex justify-center gap-2">
                        <button onclick='editUsage(@json($usage))' class="text-gray-400 hover:text-gold-400"><ion-icon name="create-outline" class="text-lg"></ion-icon></button>
                        <form action="{{ route('admin.resources.usages.destroy', $usage->id) }}" method="POST" onsubmit="return confirm('¿Eliminar tipo de uso?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-gray-400 hover:text-red-400"><ion-icon name="trash-outline" class="text-lg"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
