<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Mes Notifications</h1>
                <p class="mt-1 text-sm text-gray-600">Restez informé des dernières actualités et mises à jour</p>
            </div>
            <div class="flex items-center space-x-4">
                @if($notifications->count() > 0)
                    <form method="POST" action="{{ route('notifications.mark-all-as-read') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-check-double mr-2"></i>
                            Tout marquer comme lu
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour au tableau de bord
                </a>
            </div>
        </div>

        <!-- Notifications -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            @if($notifications->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($notifications as $notification)
                        <div class="p-6 hover:bg-gray-50 transition-colors duration-200 {{ $notification->isReadBy(auth()->user()) ? 'bg-gray-50' : 'bg-blue-50 border-l-4 border-blue-400' }}">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <!-- En-tête de la notification -->
                                    <div class="flex items-center space-x-3 mb-3">
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $notification->type_badge }}">
                                            @switch($notification->type)
                                                @case('info')
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    Information
                                                    @break
                                                @case('success')
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                    Succès
                                                    @break
                                                @case('warning')
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                                    Avertissement
                                                    @break
                                                @case('error')
                                                    <i class="fas fa-times-circle mr-1"></i>
                                                    Erreur
                                                    @break
                                                @case('promotion')
                                                    <i class="fas fa-tag mr-1"></i>
                                                    Promotion
                                                    @break
                                                @case('product')
                                                    <i class="fas fa-box mr-1"></i>
                                                    Produit
                                                    @break
                                                @case('system')
                                                    <i class="fas fa-cog mr-1"></i>
                                                    Système
                                                    @break
                                                @case('stock')
                                                    <i class="fas fa-warehouse mr-1"></i>
                                                    Stock
                                                    @break
                                                @default
                                                    <i class="fas fa-bell mr-1"></i>
                                                    {{ ucfirst($notification->type) }}
                                            @endswitch
                                        </span>
                                        
                                        @if($notification->sent_at)
                                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Envoyée
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-clock mr-1"></i>
                                                En attente
                                            </span>
                                        @endif
                                        
                                        @if($notification->isReadBy(auth()->user()))
                                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                <i class="fas fa-eye mr-1"></i>
                                                Lue
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                <i class="fas fa-eye-slash mr-1"></i>
                                                Non lue
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Titre et contenu -->
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                        <a href="{{ route('notifications.show', $notification) }}" class="hover:text-[#7a6b5f] transition-colors duration-200">
                                            {{ $notification->title }}
                                        </a>
                                    </h3>
                                    
                                    <p class="text-gray-600 mb-4 leading-relaxed">
                                        {{ Str::limit($notification->message, 200) }}
                                    </p>

                                    <!-- Métadonnées -->
                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <div class="flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ $notification->created_at->format('d/m/Y à H:i') }}
                                            </span>
                                            @if($notification->scheduled_at)
                                                <span class="flex items-center">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Programmée pour {{ $notification->scheduled_at->format('d/m/Y à H:i') }}
                                                </span>
                                            @endif
                                            @if($notification->sent_at)
                                                <span class="flex items-center">
                                                    <i class="fas fa-paper-plane mr-1"></i>
                                                    Envoyée le {{ $notification->sent_at->format('d/m/Y à H:i') }}
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('notifications.show', $notification) }}" 
                                               class="inline-flex items-center px-3 py-1 text-sm font-medium text-[#7a6b5f] hover:text-[#6a5b4f] transition-colors duration-200">
                                                Lire la suite
                                                <i class="fas fa-arrow-right ml-1"></i>
                                            </a>
                                            
                                            @if($notification->isReadBy(auth()->user()))
                                                <form method="POST" action="{{ route('notifications.mark-as-unread', $notification) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-gray-600 hover:text-gray-800 transition-colors duration-200">
                                                        <i class="fas fa-eye-slash mr-1"></i>
                                                        Marquer non lue
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('notifications.mark-as-read', $notification) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-600 hover:text-green-800 transition-colors duration-200">
                                                        <i class="fas fa-check mr-1"></i>
                                                        Marquer lue
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($notifications->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-12">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-gray-100 mb-4">
                        <i class="fas fa-bell text-gray-400 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune notification</h3>
                    <p class="text-gray-500 mb-6">Vous n'avez aucune notification pour le moment.</p>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white text-sm rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                        <i class="fas fa-home mr-2"></i>
                        Retour au tableau de bord
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
