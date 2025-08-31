<x-layouts.admin>
    <x-slot name="page-title">Modifier le Rôle</x-slot>

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Modifier le Rôle : {{ ucfirst($role->name) }}</h1>
            <a href="{{ route('admin.roles.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour
            </a>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Informations du Rôle</h2>
            </div>
            
            <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <!-- Role Name -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du Rôle <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name', $role->name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#7a6b5f] focus:border-[#7a6b5f] @error('name') border-red-500 @enderror"
                           placeholder="ex: manager, editor, moderator"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Permissions -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-4">
                        Permissions
                    </label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @php
                            $rolePermissions = $role->permissions->pluck('name')->toArray();
                            $permissionGroups = [
                                'Dashboard' => $permissions->where('name', 'like', 'view-dashboard'),
                                'Produits' => $permissions->where('name', 'like', '%products%'),
                                'Catégories' => $permissions->where('name', 'like', '%categories%'),
                                'Commandes' => $permissions->where('name', 'like', '%orders%'),
                                'Utilisateurs' => $permissions->where('name', 'like', '%users%'),
                                'Couriers' => $permissions->where('name', 'like', '%couriers%'),
                                'Ingrédients' => $permissions->where('name', 'like', '%ingredients%'),
                                'Messages' => $permissions->where('name', 'like', '%messages%'),
                                'Notifications' => $permissions->where('name', 'like', '%notifications%'),
                                'Profil' => $permissions->where('name', 'like', '%profile%'),
                                'Client' => $permissions->where('name', 'like', '%cart%')->merge($permissions->where('name', 'like', '%wishlist%'))->merge($permissions->where('name', 'like', 'contact-support')),
                            ];
                        @endphp

                        @foreach($permissionGroups as $groupName => $groupPermissions)
                            @if($groupPermissions->count() > 0)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-medium text-gray-900 mb-3">{{ $groupName }}</h3>
                                    <div class="space-y-2">
                                        @foreach($groupPermissions as $permission)
                                            <label class="flex items-center">
                                                <input type="checkbox" 
                                                       name="permissions[]" 
                                                       value="{{ $permission->name }}"
                                                       class="rounded border-gray-300 text-[#7a6b5f] focus:ring-[#7a6b5f]"
                                                       {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-700">{{ $permission->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.roles.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" class="bg-[#7a6b5f] text-white px-6 py-2 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                        <i class="fas fa-save mr-2"></i>
                        Mettre à Jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
