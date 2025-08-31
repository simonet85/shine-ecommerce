<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Détails de la Notification</h1>
                <p class="mt-1 text-sm text-gray-600">{{ $notification->title }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.notifications.edit', $notification) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-edit mr-1"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.notifications.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Retour
                </a>
            </div>
        </div>

        <!-- Notification Information -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Basic Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-[#7a6b5f]"></i>
                    Informations de base
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Titre</label>
                        <p class="text-sm text-gray-900 font-medium">{{ $notification->title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Type</label>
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
                                @default
                                    {{ $notification->type }}
                            @endswitch
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Audience cible</label>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                            @switch($notification->target_audience)
                                @case('all')
                                    Tous les utilisateurs
                                    @break
                                @case('customers')
                                    Clients uniquement
                                    @break
                                @case('admins')
                                    Administrateurs uniquement
                                    @break
                                @default
                                    {{ $notification->target_audience }}
                            @endswitch
                        </span>
                    </div>
                </div>
            </div>

            <!-- Scheduling Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-clock mr-2 text-[#7a6b5f]"></i>
                    Programmation
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Date de création</label>
                        <p class="text-sm text-gray-900">{{ $notification->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Programmée pour</label>
                        @if($notification->scheduled_at)
                            <p class="text-sm text-gray-900">{{ $notification->scheduled_at->format('d/m/Y H:i') }}</p>
                        @else
                            <p class="text-sm text-gray-400">Immédiate</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Envoyée le</label>
                        @if($notification->sent_at)
                            <p class="text-sm text-gray-900">{{ $notification->sent_at->format('d/m/Y H:i') }}</p>
                        @else
                            <p class="text-sm text-gray-400">Pas encore envoyée</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-toggle-on mr-2 text-[#7a6b5f]"></i>
                    Statut
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Statut</label>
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
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Dernière modification</label>
                        <p class="text-sm text-gray-900">{{ $notification->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Message Content -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-envelope mr-2 text-[#7a6b5f]"></i>
                    Contenu du message
                </h3>
            </div>
            <div class="p-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-900 leading-relaxed whitespace-pre-wrap">{{ $notification->message }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
