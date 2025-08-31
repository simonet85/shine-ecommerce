<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Ingrédients</h1>
                <p class="mt-1 text-sm text-gray-600">Gérez tous les ingrédients cosmétiques</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('admin.ingredients.create') }}" class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>
                    Nouvel Ingrédient
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form method="GET" class="flex flex-col lg:flex-row items-end gap-4">
                <div class="flex-1 min-w-0">
                    <label for="search" class="flex items-center text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-[#7a6b5f]"></i>
                        Recherche
                    </label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                           placeholder="Nom ou description de l'ingrédient...">
                </div>
                
                <div class="flex-1 min-w-0">
                    <label for="status" class="flex items-center text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-filter mr-2 text-[#7a6b5f]"></i>
                        Statut
                    </label>
                    <select name="status" id="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
                
                <div class="flex items-end space-x-2">
                    <button type="submit" class="px-2 py-1 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-all duration-200 font-medium flex items-center justify-center text-sm">
                        <i class="fas fa-filter mr-1.5"></i>
                        Filtrer
                    </button>
                    <a href="{{ route('admin.ingredients.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200 font-medium flex items-center justify-center">
                        <i class="fas fa-undo mr-2"></i>
                        Restaurer
                    </a>
                </div>
            </form>
        </div>

        <!-- Ingredients Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Ingrédient</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Description</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Bénéfices</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Produits</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Statut</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($ingredients as $ingredient)
                            <tr class="hover:bg-gray-50 transition-all duration-200">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                                                                 <div class="flex-shrink-0 h-10 w-10 bg-[#7a6b5f]  bg-opacity-10 rounded-lg flex items-center justify-center">
                                             <i class="{{ $ingredient->icon ?? 'fas fa-leaf' }} text-white text-sm"></i>
                                         </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $ingredient->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="max-w-xs mx-auto">
                                        <span class="text-sm text-gray-600">
                                            {{ Str::limit($ingredient->description, 80) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($ingredient->benefits)
                                        <div class="max-w-xs mx-auto">
                                            <span class="text-sm text-gray-600">
                                                {{ Str::limit($ingredient->benefits, 60) }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $ingredient->products->count() }} produit(s)
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $ingredient->active ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' }} border">
                                        {{ $ingredient->active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                                                         <div class="flex items-center justify-center space-x-2">
                                         <a href="{{ route('admin.ingredients.show', $ingredient) }}" 
                                            class="inline-flex items-center px-3 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition-all duration-200 text-sm font-medium">
                                             <i class="fas fa-eye mr-1.5"></i>
                                             Voir
                                         </a>
                                         <a href="{{ route('admin.ingredients.edit', $ingredient) }}" 
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-all duration-200 text-sm font-medium">
                                             <i class="fas fa-edit mr-1.5"></i>
                                             Modifier
                                         </a>
                                         <form action="{{ route('admin.ingredients.destroy', $ingredient) }}" method="POST" 
                                               onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet ingrédient ?')" class="inline">
                                             @csrf
                                             @method('DELETE')
                                             <button type="submit" 
                                                     class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-all duration-200 text-sm font-medium">
                                                 <i class="fas fa-trash mr-1.5"></i>
                                                 Supprimer
                                             </button>
                                         </form>
                                     </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-leaf text-2xl text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-500 text-lg font-medium">Aucun ingrédient trouvé</p>
                                        <p class="text-gray-400 text-sm mt-1">Commencez par créer votre premier ingrédient</p>
                                        <a href="{{ route('admin.ingredients.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                                            <i class="fas fa-plus mr-2"></i>
                                            Créer un ingrédient
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($ingredients->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Affichage de {{ $ingredients->firstItem() ?? 0 }} à {{ $ingredients->lastItem() ?? 0 }} sur {{ $ingredients->total() }} résultats
                        </div>
                        <div class="flex items-center space-x-2">
                            @if($ingredients->onFirstPage())
                                <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-chevron-left mr-1"></i>Précédent
                                </span>
                            @else
                                <a href="{{ $ingredients->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all duration-200">
                                    <i class="fas fa-chevron-left mr-1"></i>Précédent
                                </a>
                            @endif

                            <div class="flex items-center space-x-1">
                                @foreach($ingredients->getUrlRange(1, $ingredients->lastPage()) as $page => $url)
                                    @if($page == $ingredients->currentPage())
                                        <span class="px-3 py-2 text-sm font-medium text-white bg-[#7a6b5f] border border-[#7a6b5f] rounded-lg shadow-sm">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all duration-200">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>

                            @if($ingredients->hasMorePages())
                                <a href="{{ $ingredients->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all duration-200">
                                    Suivant<i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            @else
                                <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                                    Suivant<i class="fas fa-chevron-right ml-1"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
