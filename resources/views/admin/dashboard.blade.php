<x-layouts.admin>
    <div class="space-y-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Tableau de Bord</h1>
            @if(isAdmin())
                <p class="mt-2 text-gray-600">Bienvenue dans votre espace d'administration Arvéa</p>
            @else
                <p class="mt-2 text-gray-600">Bienvenue dans votre espace personnel Arvéa</p>
            @endif
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @if(isAdmin())
                <!-- Total Products -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-50 text-blue-600">
                            <i class="fas fa-box text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Produits</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_products'] }}</p>
                            <p class="text-xs text-green-600 mt-1">{{ $stats['active_products'] }} actifs</p>
                        </div>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-50 text-green-600">
                            <i class="fas fa-shopping-cart text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Commandes</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                            <p class="text-xs text-blue-600 mt-1">Toutes les commandes</p>
                        </div>
                    </div>
                </div>

                <!-- Unread Messages -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-50 text-red-600">
                            <i class="fas fa-envelope text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Messages Non Lus</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['unread_messages'] }}</p>
                            <p class="text-xs text-red-600 mt-1">Nécessitent attention</p>
                        </div>
                    </div>
                </div>

                <!-- Featured Products -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-50 text-yellow-600">
                            <i class="fas fa-star text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">En Vedette</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['featured_products'] }}</p>
                            <p class="text-xs text-yellow-600 mt-1">Produits mis en avant</p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Mes Commandes -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-50 text-green-600">
                            <i class="fas fa-shopping-cart text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Mes Commandes</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                            <p class="text-xs text-blue-600 mt-1">Commandes passées</p>
                        </div>
                    </div>
                </div>

                <!-- Mes Messages -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-50 text-red-600">
                            <i class="fas fa-envelope text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Mes Messages</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['unread_messages'] }}</p>
                            <p class="text-xs text-red-600 mt-1">Non lus</p>
                        </div>
                    </div>
                </div>

                <!-- Produits Disponibles -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-50 text-blue-600">
                            <i class="fas fa-box text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Produits Disponibles</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_products'] }}</p>
                            <p class="text-xs text-green-600 mt-1">{{ $stats['active_products'] }} actifs</p>
                        </div>
                    </div>
                </div>

                <!-- Produits en Vedette -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-50 text-yellow-600">
                            <i class="fas fa-star text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">En Vedette</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['featured_products'] }}</p>
                            <p class="text-xs text-yellow-600 mt-1">Produits mis en avant</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        @if(isAdmin())
        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Orders -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Commandes Récentes</h3>
                        <a href="{{ route('admin.orders.index') }}" class="text-sm text-[#7a6b5f] hover:text-[#6a5b4f] font-medium">
                            Voir tout <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recent_orders->count() > 0)
                        <div class="space-y-4">
                            @foreach($recent_orders as $order)
                                <div class="flex items-center justify-between p-4 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-shopping-bag text-gray-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">#{{ $order->order_number }}</p>
                                            <p class="text-xs text-gray-500">{{ $order->user->name ?? 'Client' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-gray-900">{{ formatPrice($order->total_amount) }}</p>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">Aucune commande récente</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Messages -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Messages Récents</h3>
                        <a href="{{ route('admin.messages.index') }}" class="text-sm text-[#7a6b5f] hover:text-[#6a5b4f] font-medium">
                            Voir tout <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recent_messages->count() > 0)
                        <div class="space-y-4">
                            @foreach($recent_messages as $message)
                                <div class="flex items-center justify-between p-4 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ !$message->read ? 'bg-blue-50 border-l-4 border-blue-400' : '' }}">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-gray-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $message->name }}</p>
                                            <p class="text-xs text-gray-500">{{ Str::limit($message->subject, 40) }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">{{ $message->created_at->format('d/m/Y') }}</p>
                                        @if(!$message->read)
                                            <span class="inline-flex w-2 h-2 bg-red-500 rounded-full mt-1"></span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-envelope text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">Aucun message récent</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Notifications -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Notifications Récentes</h3>
                    <a href="{{ route('notifications.index') }}" class="text-sm text-[#7a6b5f] hover:text-[#6a5b4f] font-medium">
                        Voir tout <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($recent_notifications->count() > 0)
                    <div class="space-y-4">
                        @foreach($recent_notifications as $notification)
                            <div class="flex items-center justify-between p-4 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $notification->type_badge }}">
                                        @switch($notification->type)
                                            @case('info')
                                                <i class="fas fa-info-circle text-sm"></i>
                                                @break
                                            @case('success')
                                                <i class="fas fa-check-circle text-sm"></i>
                                                @break
                                            @case('warning')
                                                <i class="fas fa-exclamation-triangle text-sm"></i>
                                                @break
                                            @case('error')
                                                <i class="fas fa-times-circle text-sm"></i>
                                                @break
                                            @case('promotion')
                                                <i class="fas fa-tag text-sm"></i>
                                                @break
                                            @case('product')
                                                <i class="fas fa-box text-sm"></i>
                                                @break
                                            @case('system')
                                                <i class="fas fa-cog text-sm"></i>
                                                @break
                                            @case('stock')
                                                <i class="fas fa-warehouse text-sm"></i>
                                                @break
                                            @default
                                                <i class="fas fa-bell text-sm"></i>
                                        @endswitch
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                                        <p class="text-xs text-gray-500">{{ Str::limit($notification->message, 50) }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">{{ $notification->created_at->format('d/m/Y') }}</p>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        @switch($notification->target_audience)
                                            @case('all')
                                                Tous
                                                @break
                                            @case('customers')
                                                Clients
                                                @break
                                            @case('admins')
                                                Admins
                                                @break
                                            @default
                                                {{ ucfirst($notification->target_audience) }}
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-bell text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Aucune notification récente</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions Rapides</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @if(isAdmin())
                    <a href="{{ route('admin.products.create') }}" class="flex items-center p-4 rounded-lg border border-gray-200 hover:border-[#7a6b5f] hover:bg-[#7a6b5f] hover:text-white transition-all duration-200">
                        <i class="fas fa-plus-circle text-xl mr-3"></i>
                        <div>
                            <p class="font-medium">Nouveau Produit</p>
                            <p class="text-sm opacity-75">Ajouter un produit</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="flex items-center p-4 rounded-lg border border-gray-200 hover:border-[#7a6b5f] hover:bg-[#7a6b5f] hover:text-white transition-all duration-200">
                        <i class="fas fa-tag text-xl mr-3"></i>
                        <div>
                            <p class="font-medium">Nouvelle Catégorie</p>
                            <p class="text-sm opacity-75">Créer une catégorie</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.notifications.create') }}" class="flex items-center p-4 rounded-lg border border-gray-200 hover:border-[#7a6b5f] hover:bg-[#7a6b5f] hover:text-white transition-all duration-200">
                        <i class="fas fa-bell text-xl mr-3"></i>
                        <div>
                            <p class="font-medium">Nouvelle Notification</p>
                            <p class="text-sm opacity-75">Envoyer une notification</p>
                        </div>
                    </a>
                @else
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center p-4 rounded-lg border border-gray-200 hover:border-[#7a6b5f] hover:bg-[#7a6b5f] hover:text-white transition-all duration-200">
                        <i class="fas fa-user-edit text-xl mr-3"></i>
                        <div>
                            <p class="font-medium">Modifier Profil</p>
                            <p class="text-sm opacity-75">Mettre à jour mes informations</p>
                        </div>
                    </a>
                    <a href="{{ route('notifications.index') }}" class="flex items-center p-4 rounded-lg border border-gray-200 hover:border-[#7a6b5f] hover:bg-[#7a6b5f] hover:text-white transition-all duration-200">
                        <i class="fas fa-bell text-xl mr-3"></i>
                        <div>
                            <p class="font-medium">Mes Notifications</p>
                            <p class="text-sm opacity-75">Voir mes notifications</p>
                        </div>
                    </a>
                    <a href="{{ route('shop.index') }}" class="flex items-center p-4 rounded-lg border border-gray-200 hover:border-[#7a6b5f] hover:bg-[#7a6b5f] hover:text-white transition-all duration-200">
                        <i class="fas fa-shopping-bag text-xl mr-3"></i>
                        <div>
                            <p class="font-medium">Boutique</p>
                            <p class="text-sm opacity-75">Voir les produits</p>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
