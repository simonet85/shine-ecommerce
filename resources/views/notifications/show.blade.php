<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#7a6b5f] transition-colors duration-200">
                        Tableau de bord
                    </a>
                    <span>/</span>
                    <a href="{{ route('notifications.index') }}" class="hover:text-[#7a6b5f] transition-colors duration-200">
                        Notifications
                    </a>
                    <span>/</span>
                    <span class="text-gray-900">{{ Str::limit($notification->title, 30) }}</span>
                </nav>
                <h1 class="text-2xl font-bold text-gray-900">{{ $notification->title }}</h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('notifications.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour aux notifications
                </a>
            </div>
        </div>

        <!-- Notification détaillée -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- En-tête de la notification -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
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
                    </div>
                    
                    <div class="text-sm text-gray-500">
                        <span class="flex items-center">
                            <i class="fas fa-calendar mr-1"></i>
                            {{ $notification->created_at->format('d/m/Y à H:i') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Contenu de la notification -->
            <div class="px-6 py-8">
                <div class="prose max-w-none">
                    <div class="text-gray-700 leading-relaxed text-lg">
                        {!! nl2br(e($notification->message)) !!}
                    </div>
                </div>
            </div>

            <!-- Métadonnées -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                    <div class="flex items-center">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        <span>
                            <strong>Créée le :</strong><br>
                            {{ $notification->created_at->format('d/m/Y à H:i') }}
                        </span>
                    </div>
                    
                    @if($notification->scheduled_at)
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2 text-gray-400"></i>
                            <span>
                                <strong>Programmée pour :</strong><br>
                                {{ $notification->scheduled_at->format('d/m/Y à H:i') }}
                            </span>
                        </div>
                    @endif
                    
                    @if($notification->sent_at)
                        <div class="flex items-center">
                            <i class="fas fa-paper-plane mr-2 text-gray-400"></i>
                            <span>
                                <strong>Envoyée le :</strong><br>
                                {{ $notification->sent_at->format('d/m/Y à H:i') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('notifications.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour aux notifications
                </a>
                
                @if($notification->isReadBy(auth()->user()))
                    <form method="POST" action="{{ route('notifications.mark-as-unread', $notification) }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                            <i class="fas fa-eye-slash mr-2"></i>
                            Marquer comme non lue
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('notifications.mark-as-read', $notification) }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-check mr-2"></i>
                            Marquer comme lue
                        </button>
                    </form>
                @endif
            </div>
            
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white text-sm rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                <i class="fas fa-home mr-2"></i>
                Retour au tableau de bord
            </a>
        </div>
    </div>
</x-layouts.admin>
