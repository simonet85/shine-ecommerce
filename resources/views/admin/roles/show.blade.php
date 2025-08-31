<x-layouts.admin>
    <x-slot name="page-title">Détails du Rôle</x-slot>

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Détails du Rôle : {{ ucfirst($role->name) }}</h1>
            <div class="flex space-x-3">
                <a href="{{ route('admin.roles.edit', $role) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.roles.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Role Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Informations du Rôle</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom du Rôle</label>
                            <p class="mt-1 text-sm text-gray-900">{{ ucfirst($role->name) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom Technique</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono">{{ $role->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date de Création</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $role->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dernière Modification</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $role->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users with this Role -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Utilisateurs avec ce Rôle</h2>
                </div>
                <div class="p-6">
                    @if($role->users->count() > 0)
                        <div class="space-y-3">
                            @foreach($role->users as $user)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-[#7a6b5f] rounded-full flex items-center justify-center">
                                            <span class="text-white font-medium text-sm">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $user->created_at->format('d/m/Y') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">Aucun utilisateur avec ce rôle</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Permissions -->
        <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Permissions ({{ $role->permissions->count() }})</h2>
            </div>
            <div class="p-6">
                @if($role->permissions->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @php
                            $permissionGroups = [
                                'Dashboard' => $role->permissions->where('name', 'like', 'view-dashboard'),
                                'Produits' => $role->permissions->where('name', 'like', '%products%'),
                                'Catégories' => $role->permissions->where('name', 'like', '%categories%'),
                                'Commandes' => $role->permissions->where('name', 'like', '%orders%'),
                                'Utilisateurs' => $role->permissions->where('name', 'like', '%users%'),
                                'Couriers' => $role->permissions->where('name', 'like', '%couriers%'),
                                'Ingrédients' => $role->permissions->where('name', 'like', '%ingredients%'),
                                'Messages' => $role->permissions->where('name', 'like', '%messages%'),
                                'Notifications' => $role->permissions->where('name', 'like', '%notifications%'),
                                'Profil' => $role->permissions->where('name', 'like', '%profile%'),
                                'Client' => $role->permissions->where('name', 'like', '%cart%')->merge($role->permissions->where('name', 'like', '%wishlist%'))->merge($role->permissions->where('name', 'like', 'contact-support')),
                            ];
                        @endphp

                        @foreach($permissionGroups as $groupName => $groupPermissions)
                            @if($groupPermissions->count() > 0)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-medium text-gray-900 mb-3">{{ $groupName }}</h3>
                                    <div class="space-y-2">
                                        @foreach($groupPermissions as $permission)
                                            <div class="flex items-center">
                                                <i class="fas fa-check text-green-500 mr-2"></i>
                                                <span class="text-sm text-gray-700">{{ $permission->name }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Aucune permission assignée à ce rôle</p>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
