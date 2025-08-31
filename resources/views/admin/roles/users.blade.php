<x-layouts.admin>
    <x-slot name="page-title">Gestion des utilisateurs</x-slot>

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Gestion des utilisateurs</h1>
                <p class="text-gray-600 mt-2">Assignez des rôles aux utilisateurs de votre application</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.notifications.index') }}" class="bg-[#7a6b5f] text-white px-4 py-2 rounded-md hover:bg-[#6a5b4f] focus:outline-none focus:ring-2 focus:ring-[#7a6b5f]">
                    <i class="fas fa-bell mr-2"></i>
                    Gérer les notifications
                </a>
                <a href="{{ route('admin.roles.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Retour aux rôles
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Liste des utilisateurs -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Utilisateurs</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Utilisateur
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Rôles actuels
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($user->profile_image)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                    <i class="fas fa-user text-gray-600"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $user->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                ID: {{ $user->id }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($user->roles as $role)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ ucfirst($role->name) }}
                                            </span>
                                        @endforeach
                                        @if($user->roles->count() === 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                Aucun rôle
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="openRoleModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->roles->pluck('name')->implode(',') }}')" class="text-blue-600 hover:text-blue-900">
                                        Assigner un rôle
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section des Notifications -->
    <div class="mt-8 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Notifications récentes</h2>
                <a href="{{ route('admin.notifications.index') }}" class="text-[#7a6b5f] hover:text-[#6a5b4f] text-sm font-medium">
                    Voir toutes les notifications
                </a>
            </div>
        </div>
        
        <div class="p-6">
            @if($notifications->count() > 0)
                <div class="space-y-4">
                    @foreach($notifications as $notification)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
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
                                    <div class="flex items-center text-xs text-gray-500 space-x-4">
                                        <span>
                                            <i class="fas fa-calendar mr-1"></i>
                                            Créée le {{ $notification->created_at->format('d/m/Y H:i') }}
                                        </span>
                                        @if($notification->scheduled_at)
                                            <span>
                                                <i class="fas fa-clock mr-1"></i>
                                                Programmée pour {{ $notification->scheduled_at->format('d/m/Y H:i') }}
                                            </span>
                                        @endif
                                        @if($notification->sent_at)
                                            <span>
                                                <i class="fas fa-paper-plane mr-1"></i>
                                                Envoyée le {{ $notification->sent_at->format('d/m/Y H:i') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.notifications.show', $notification) }}" 
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        <i class="fas fa-eye mr-1"></i>
                                        Voir
                                    </a>
                                    <a href="{{ route('admin.notifications.edit', $notification) }}" 
                                       class="text-green-600 hover:text-green-800 text-sm font-medium">
                                        <i class="fas fa-edit mr-1"></i>
                                        Modifier
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-bell text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Aucune notification active</p>
                    <p class="text-gray-400 text-sm">Créez votre première notification pour commencer</p>
                    <a href="{{ route('admin.notifications.create') }}" class="inline-flex items-center mt-4 px-4 py-2 bg-[#7a6b5f] text-white text-sm rounded-md hover:bg-[#6a5b4f] transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Créer une notification
                    </a>
                </div>
            @endif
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
                        <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeRoleModal()" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Annuler
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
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
