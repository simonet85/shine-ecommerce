<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Catégories</h1>
                <p class="mt-1 text-sm text-gray-600">Gérez les catégories de vos produits</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>
                    Nouvelle Catégorie
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6">
            <form method="GET" class="flex flex-col lg:flex-row items-end gap-4">
                <div class="flex-1 min-w-0">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent"
                           placeholder="Nom de la catégorie...">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-2 bg-[#7a6b5f] text-white rounded-md hover:bg-[#6a5b4f] transition-colors duration-200 whitespace-nowrap">
                        <i class="fas fa-search mr-2"></i>
                        Rechercher
                    </button>
                </div>
            </form>
        </div>

        <!-- Categories Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Catégorie</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/5">Description</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Produits</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-12 w-12">
                                            @if($category->image_path && file_exists(public_path($category->image_path)))
                                                <img class="h-12 w-12 rounded-lg object-cover shadow-sm border border-gray-100" 
                                                     src="{{ asset($category->image_path) }}" 
                                                     alt="{{ $category->name }}">
                                            @else
                                                <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center shadow-sm border border-gray-100">
                                                    <i class="fas fa-tag text-gray-400"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $category->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $category->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-700 leading-relaxed">{{ Str::limit($category->description, 80) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $category->products_count ?? 0 }} produits
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('admin.categories.edit', $category) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100 transition-colors duration-200"
                                           title="Modifier">
                                            <i class="fas fa-edit mr-1"></i>
                                            Modifier
                                        </a>
                                        <a href="{{ route('admin.categories.show', $category) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-[#7a6b5f] bg-[#ffffff] bg-opacity-10 rounded-md hover:bg-opacity-20 transition-colors duration-200"
                                           title="Voir détails">
                                            <i class="fas fa-eye mr-1"></i>
                                            Voir
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100 transition-colors duration-200"
                                                    title="Supprimer">
                                                <i class="fas fa-trash mr-1"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-tag text-4xl mb-4"></i>
                                        <p class="text-lg font-medium">Aucune catégorie trouvée</p>
                                        <p class="text-sm">Commencez par ajouter votre première catégorie.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($categories->hasPages())
                <div class="px-6 py-3 border-t border-gray-200">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
