<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Notifications</h1>
                <p class="mt-1 text-sm text-gray-600">Gérez vos notifications et campagnes</p>
            </div>
            <a href="{{ route('admin.notifications.create') }}" class="inline-flex items-center px-3 py-2 bg-[#7a6b5f] text-white text-sm rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                <i class="fas fa-plus mr-1"></i>
                Nouvelle Notification
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
            <form method="GET" class="flex flex-col lg:flex-row items-end gap-4">
                <div class="flex-1 min-w-0">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           placeholder="Titre ou message..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                </div>
                
                <div class="flex-1 min-w-0">
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" id="type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                        <option value="">Tous les types</option>
                        <option value="info" {{ request('type') === 'info' ? 'selected' : '' }}>Information</option>
                        <option value="success" {{ request('type') === 'success' ? 'selected' : '' }}>Succès</option>
                        <option value="warning" {{ request('type') === 'warning' ? 'selected' : '' }}>Avertissement</option>
                        <option value="error" {{ request('type') === 'error' ? 'selected' : '' }}>Erreur</option>
                        <option value="promotion" {{ request('type') === 'promotion' ? 'selected' : '' }}>Promotion</option>
                        <option value="product" {{ request('type') === 'product' ? 'selected' : '' }}>Produit</option>
                        <option value="system" {{ request('type') === 'system' ? 'selected' : '' }}>Système</option>
                        <option value="stock" {{ request('type') === 'stock' ? 'selected' : '' }}>Stock</option>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-2 bg-[#7a6b5f] text-white text-sm rounded-md hover:bg-[#6a5b4f] transition-colors duration-200 whitespace-nowrap">
                        <i class="fas fa-search mr-2"></i>
                        Filtrer
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Notification</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/8">Audience</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/8">Programmée</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12">Statut</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($notifications as $notification)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-[#7a6b5f] bg-opacity-20 flex items-center justify-center">
                                                <i class="fas fa-bell text-[#7a6b5f]"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $notification->title }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($notification->message, 60) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $notification->type_badge }}">
                                        @switch($notification->type)
                                            @case('info')
                                                Information
                                                @break
                                            @case('success')
                                                Succès
                                                @break
                                            @case('warning')
                                                Avertissement
                                                @break
                                            @case('error')
                                                Erreur
                                                @break
                                            @case('promotion')
                                                Promotion
                                                @break
                                            @case('product')
                                                Produit
                                                @break
                                            @case('system')
                                                Système
                                                @break
                                            @case('stock')
                                                Stock
                                                @break
                                            @default
                                                {{ ucfirst($notification->type) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        @switch($notification->target_audience)
                                            @case('all')
                                                Tous
                                                @break
                                            @case('customers')
                                                Clients
                                                @break
                                            @case('admins')
                                                Administrateurs
                                                @break
                                            @default
                                                {{ $notification->target_audience }}
                                        @endswitch
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($notification->scheduled_at)
                                        {{ $notification->scheduled_at->format('d/m/Y H:i') }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($notification->active)
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('admin.notifications.show', $notification) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-[#7a6b5f] bg-[#ffffff] bg-opacity-10 rounded-md hover:bg-opacity-20 transition-colors duration-200"
                                           title="Voir détails">
                                            <i class="fas fa-eye mr-1"></i>
                                            Voir
                                        </a>
                                        <a href="{{ route('admin.notifications.edit', $notification) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100 transition-colors duration-200"
                                           title="Modifier">
                                            <i class="fas fa-edit mr-1"></i>
                                            Modifier
                                        </a>
                                        <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST" 
                                              class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100 transition-colors duration-200"
                                                    title="Supprimer">
                                                <i class="fas fa-trash mr-1"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-bell text-4xl mb-4"></i>
                                        <p class="text-lg font-medium">Aucune notification trouvée</p>
                                        <p class="text-sm">Commencez par créer votre première notification.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($notifications->hasPages())
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 px-6 py-4">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
