@php
use App\Models\User;
@endphp

<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Détails de l'utilisateur</h1>
                <p class="mt-1 text-sm text-gray-600">Informations et notifications pour {{ $user->name }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Retour à la liste
                </a>
                <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-edit mr-1"></i>
                    Modifier
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Informations de l'utilisateur -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Informations personnelles</h2>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="flex-shrink-0 h-20 w-20">
                            @if($user->profile_image)
                                <img class="h-20 w-20 rounded-full object-cover" src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}">
                            @else
                                <div class="h-20 w-20 rounded-full bg-gray-300 flex items-center justify-center">
                                    <i class="fas fa-user text-gray-600 text-2xl"></i>
                                </div>
                            @endif
                        </div>
                        <div class="ml-6">
                            <h3 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h3>
                            <p class="text-gray-600">{{ $user->email }}</p>
                            <div class="flex items-center mt-2">
                                @foreach($user->roles as $role)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2">
                                        {{ ucfirst($role->name) }}
                                    </span>
                                @endforeach
                                @if($user->roles->count() === 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Aucun rôle
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">ID Utilisateur</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date d'inscription</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dernière connexion</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <p class="mt-1 text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Actif
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications pertinentes -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-900">Notifications pertinentes</h2>
                        <a href="{{ route('admin.notifications.index') }}" class="text-[#7a6b5f] hover:text-[#6a5b4f] text-sm font-medium">
                            Voir toutes
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($notifications->count() > 0)
                        <div class="space-y-4">
                            @foreach($notifications as $notification)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-200">
                                    <div class="flex items-center space-x-2 mb-2">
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
                                                    {{ ucfirst($notification->target_audience) }}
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
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $notification->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-2">{{ Str::limit($notification->message, 100) }}</p>
                                    <div class="text-xs text-gray-500">
                                        <div class="flex items-center justify-between">
                                            <span>
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ $notification->created_at->format('d/m/Y H:i') }}
                                            </span>
                                            <a href="{{ route('admin.notifications.show', $notification) }}" 
                                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                <i class="fas fa-eye mr-1"></i>
                                                Voir détails
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-bell text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 text-lg">Aucune notification pertinente</p>
                            <p class="text-gray-400 text-sm">Aucune notification n'est destinée à cet utilisateur</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Actions rapides</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('admin.users.edit', $user) }}" 
                       class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex-shrink-0">
                            <i class="fas fa-edit text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-900">Modifier l'utilisateur</h3>
                            <p class="text-sm text-gray-500">Modifier les informations</p>
                        </div>
                    </a>

                    <button onclick="openRoleModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->roles->pluck('name')->implode(',') }}')" 
                            class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200 text-left">
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-tag text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-900">Assigner un rôle</h3>
                            <p class="text-sm text-gray-500">Gérer les permissions</p>
                        </div>
                    </button>

                    <a href="{{ route('admin.notifications.create') }}" 
                       class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex-shrink-0">
                            <i class="fas fa-bell text-[#7a6b5f] text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-sm font-medium text-gray-900">Créer une notification</h3>
                            <p class="text-sm text-gray-500">Envoyer un message</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour assigner un rôle -->
    <div id="roleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Assigner un rôle à <span id="userName"></span></h3>
                
                <form id="assignRoleForm" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Sélectionner un rôle</label>
                        <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeRoleModal()" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Annuler
                        </button>
                        <button type="submit" class="bg-[#7a6b5f] text-white px-4 py-2 rounded-md hover:bg-[#6a5b4f] focus:outline-none focus:ring-2 focus:ring-[#7a6b5f]">
                            Assigner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openRoleModal(userId, userName, currentRoles) {
            document.getElementById('userName').textContent = userName;
            document.getElementById('assignRoleForm').action = `/admin/users/${userId}/assign-role`;
            document.getElementById('roleModal').classList.remove('hidden');
            
            // Pré-sélectionner le rôle actuel s'il y en a un
            if (currentRoles && currentRoles.split(',').length > 0) {
                document.getElementById('role').value = currentRoles.split(',')[0];
            }
        }
        
        function closeRoleModal() {
            document.getElementById('roleModal').classList.add('hidden');
        }
        
        // Fermer le modal en cliquant à l'extérieur
        document.getElementById('roleModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRoleModal();
            }
        });
    </script>
</x-layouts.admin>
