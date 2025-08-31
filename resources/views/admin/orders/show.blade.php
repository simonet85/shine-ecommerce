<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Détails de la Commande</h1>
                <p class="mt-1 text-sm text-gray-600">Commande #{{ $order->order_number }}</p>
            </div>
            <div class="flex space-x-3">
                @if(hasRole('admin'))
                    <a href="{{ route('admin.orders.edit', $order) }}" class="inline-flex items-center px-4 py-2 text-white rounded-lg transition-colors duration-200" style="background-color: #786b5c;" onmouseover="this.style.backgroundColor='#6a5b4f'" onmouseout="this.style.backgroundColor='#786b5c'">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier
                    </a>
                @endif
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour
                </a>
            </div>
        </div>

        <!-- Order Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Informations de la commande</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Numéro de commande</label>
                            <p class="text-sm text-gray-900 font-medium">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de commande</label>
                            <p class="text-sm text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Montant total</label>
                            <p class="text-sm text-gray-900 font-semibold">{{ formatPrice($order->total_amount) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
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
                            @endphp
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }} border">
                                {{ $statusLabels[$order->status] ?? $order->status }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Informations client</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du client</label>
                            <p class="text-sm text-gray-900 font-medium">{{ $order->user->name ?? 'Client supprimé' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <p class="text-sm text-gray-900">{{ $order->user->email ?? 'Non disponible' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                            <p class="text-sm text-gray-900">{{ $order->user->phone ?? 'Non disponible' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Shipping Information -->
                @if($order->shipping_address)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Adresse de livraison</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
                @endif

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Articles commandés</h3>
                    @if($order->items && $order->items->count() > 0)
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-12 w-12">
                                            <img class="h-12 w-12 rounded-md object-cover" 
                                                 src="{{ $item->product->image_path ? asset($item->product->image_path) : 'https://via.placeholder.com/48x48?text=' . urlencode(substr($item->product->name, 0, 1)) }}" 
                                                 alt="{{ $item->product->name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                            <div class="text-sm text-gray-500">Quantité: {{ $item->quantity }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">{{ formatPrice($item->price) }}</div>
                                        <div class="text-sm text-gray-500">Total: {{ formatPrice($item->price * $item->quantity) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400 italic">Aucun article trouvé</p>
                    @endif
                </div>

                <!-- Notes -->
                @if($order->notes)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Notes</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $order->notes }}</p>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Courier Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Coursier assigné</h3>
                    @if($order->courier)
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                <p class="text-sm text-gray-900 font-medium">{{ $order->courier->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <p class="text-sm text-gray-900">{{ $order->courier->phone }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <p class="text-sm text-gray-900">{{ $order->courier->email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                                <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $order->courier->availability ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' }} border">
                                    {{ $order->courier->availability ? 'Disponible' : 'Indisponible' }}
                                </span>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-gray-400 italic">Aucun coursier assigné</p>
                        @if(hasRole('admin'))
                            <a href="{{ route('admin.orders.edit', $order) }}" class="mt-3 inline-flex items-center px-3 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 text-sm">
                                <i class="fas fa-user-plus mr-2"></i>
                                Assigner un coursier
                            </a>
                        @else
                            <button disabled class="mt-3 inline-flex items-center px-3 py-2 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed text-sm">
                                <i class="fas fa-user-plus mr-2"></i>
                                Assigner un coursier
                            </button>
                        @endif
                    @endif
                </div>

                <!-- Order Timeline -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Historique</h3>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-2 h-2 bg-green-400 rounded-full mt-2"></div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Commande créée</p>
                                <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @if($order->updated_at != $order->created_at)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-2 h-2 bg-blue-400 rounded-full mt-2"></div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Dernière modification</p>
                                <p class="text-sm text-gray-500">{{ $order->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Actions rapides</h3>
                    <div class="space-y-2">
                        @if(hasRole('admin'))
                            <a href="{{ route('admin.orders.edit', $order) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors duration-200 text-sm font-medium">
                                <i class="fas fa-edit mr-2"></i>
                                Modifier la commande
                            </a>
                            @if($order->status !== 'delivered' && $order->status !== 'cancelled')
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="w-full" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors duration-200 text-sm font-medium">
                                    <i class="fas fa-times mr-2"></i>
                                    Annuler la commande
                                </button>
                            </form>
                            @endif
                        @else
                            <div class="text-sm text-gray-500 text-center py-2">
                                Seuls les administrateurs peuvent modifier les commandes
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
