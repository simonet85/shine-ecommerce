<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Commandes</h1>
                <p class="mt-1 text-sm text-gray-600">Gérez toutes les commandes et leur statut</p>
            </div>
            <div class="mt-4 sm:mt-0">
                @if(hasRole('admin'))
                    <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Nouvelle Commande
                    </a>
                @endif
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form method="GET" class="flex flex-col lg:flex-row items-end gap-4">
                <div class="flex-1 min-w-0">
                    <label for="search" class="flex items-center text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-[#7a6b5f]"></i>
                        Recherche
                    </label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                           placeholder="Numéro de commande ou nom client...">
                </div>
                
                <div class="flex-1 min-w-0">
                    <label for="status" class="flex items-center text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-filter mr-2 text-[#7a6b5f]"></i>
                        Statut
                    </label>
                    <select name="status" id="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200">
                        <option value="">Tous les statuts</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>En cours</option>
                        <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Expédiée</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Livrée</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                
                <div class="flex items-end space-x-2">
                    <button type="submit" class="px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-all duration-200 font-medium flex items-center justify-center text-sm">
                        <i class="fas fa-filter mr-1.5"></i>
                        Filtrer
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200 font-medium flex items-center justify-center">
                        <i class="fas fa-undo mr-2"></i>
                        Restaurer
                    </a>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Commande</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Client</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Montant</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Statut</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Coursier</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50 transition-all duration-200">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-[#7a6b5f] rounded-lg flex items-center justify-center">
                                            <i class="fas fa-shopping-bag text-white text-sm"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</div>
                                            <div class="text-sm text-gray-500">{{ $order->items->count() }} articles</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="text-sm text-gray-900 font-medium">{{ $order->user->name ?? 'Client supprimé' }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->user->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-sm font-semibold text-gray-900">
                                        {{ formatPrice($order->total_amount) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                            'processing' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'shipped' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'delivered' => 'bg-green-50 text-green-700 border-green-200',
                                            'cancelled' => 'bg-red-50 text-red-700 border-red-200'
                                        ];
                                        $statusLabels = [
                                            'pending' => 'En attente',
                                            'processing' => 'En cours',
                                            'shipped' => 'Expédiée',
                                            'delivered' => 'Livrée',
                                            'cancelled' => 'Annulée'
                                        ];

                                        $payColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'paid' => 'bg-green-100 text-green-800',
                                            'failed' => 'bg-red-100 text-red-800',
                                            'refunded' => 'bg-gray-100 text-gray-800',
                                        ];
                                        $payLabels = [
                                            'pending' => 'Paiement en attente',
                                            'paid' => 'Payé',
                                            'failed' => 'Échec paiement',
                                            'refunded' => 'Remboursé',
                                        ];
                                    @endphp
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }} border">
                                            {{ $statusLabels[$order->status] ?? $order->status }}
                                        </span>
                                        <span class="inline-flex px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $payColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $payLabels[$order->payment_status] ?? $order->payment_status }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($order->courier)
                                        <div class="text-sm text-gray-900 font-medium">{{ $order->courier->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->courier->phone }}</div>
                                    @else
                                        <span class="text-sm text-gray-400">Non assigné</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="text-sm text-gray-900">{{ $order->created_at->format('d/m/Y') }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin.orders.show', $order) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition-all duration-200 text-sm font-medium">
                                            <i class="fas fa-eye mr-1.5"></i>
                                            Voir
                                        </a>
                                        @if(hasRole('admin'))
                                            <a href="{{ route('admin.orders.edit', $order) }}" 
                                               class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-all duration-200 text-sm font-medium">
                                                <i class="fas fa-edit mr-1.5"></i>
                                                Modifier
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-shopping-bag text-2xl text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-500 text-lg font-medium">Aucune commande trouvée</p>
                                        <p class="text-gray-400 text-sm mt-1">Commencez par créer votre première commande</p>
                                        @if(hasRole('admin'))
                                            <a href="{{ route('admin.orders.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                                                <i class="fas fa-plus mr-2"></i>
                                                Créer une commande
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Affichage de {{ $orders->firstItem() ?? 0 }} à {{ $orders->lastItem() ?? 0 }} sur {{ $orders->total() }} résultats
                        </div>
                        <div class="flex items-center space-x-2">
                            @if($orders->onFirstPage())
                                <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-chevron-left mr-1"></i>Précédent
                                </span>
                            @else
                                <a href="{{ $orders->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all duration-200">
                                    <i class="fas fa-chevron-left mr-1"></i>Précédent
                                </a>
                            @endif

                            <div class="flex items-center space-x-1">
                                @foreach($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                                    @if($page == $orders->currentPage())
                                        <span class="px-3 py-2 text-sm font-medium text-white bg-[#7a6b5f] border border-[#7a6b5f] rounded-lg shadow-sm">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all duration-200">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>

                            @if($orders->hasMorePages())
                                <a href="{{ $orders->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all duration-200">
                                    Suivant<i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            @else
                                <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                                    Suivant<i class="fas fa-chevron-right ml-1"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
