<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Produits</h1>
                <p class="mt-1 text-sm text-gray-600">Gérez tous vos produits, leurs catégories et leurs caractéristiques</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <x-permission permission="create-products">
                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Nouveau Produit
                    </a>
                </x-permission>
            </div>
        </div>

        <!-- Filters - Inline Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
            <form method="GET" class="flex flex-col lg:flex-row items-end gap-4">
                <div class="flex-1 min-w-0">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent"
                           placeholder="Nom du produit...">
                </div>
                
                <div class="flex-1 min-w-0">
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                    <select name="category" id="category" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex-1 min-w-0">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-2 bg-[#7a6b5f] text-white text-sm rounded-md hover:bg-[#6a5b4f] transition-colors duration-200 whitespace-nowrap">
                        <i class="fas fa-search mr-2"></i>
                        Filtrer
                    </button>
                </div>
            </form>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                                                         <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Produit</th>
                             <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Catégorie</th>
                             <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Prix</th>
                             <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Stock</th>
                             <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Ingrédients</th>
                             <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Statut</th>
                             <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($products as $product)
                            <tr class="hover:bg-gray-50 transition-all duration-200">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($product->image_path && file_exists(public_path($product->image_path)))
                                                <img class="h-10 w-10 rounded-md object-cover shadow-sm border border-gray-100" 
                                                     src="{{ asset($product->image_path) }}" 
                                                     alt="{{ $product->name }}">
                                            @else
                                                <div class="h-10 w-10 bg-gray-200 rounded-md flex items-center justify-center shadow-sm border border-gray-100">
                                                    <i class="fas fa-image text-gray-400 text-sm"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $product->name }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $product->category ? $product->category->name : 'Sans catégorie' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-sm font-semibold text-gray-900">
                                        {{ formatPrice($product->price) }}
                                    </span>
                                </td>
                                                                 <td class="px-6 py-4 text-center">
                                     <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-gray-50 text-gray-700 border border-gray-200">
                                         {{ $product->stock }}
                                     </span>
                                 </td>
                                 <td class="px-6 py-4 text-center">
                                     @if($product->ingredients)
                                         <div class="max-w-xs">
                                             <span class="text-sm text-gray-600">
                                                 {{ Str::limit($product->ingredients, 50) }}
                                             </span>
                                         </div>
                                     @else
                                         <span class="text-sm text-gray-400">-</span>
                                     @endif
                                 </td>
                                                                 <td class="px-6 py-4 text-center">
                                     <div class="flex flex-col items-center space-y-1">
                                         <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $product->active ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                             <i class="fas {{ $product->active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                             {{ $product->active ? 'Actif' : 'Inactif' }}
                                         </span>
                                         @if($product->featured)
                                             <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200">
                                                 <i class="fas fa-star mr-1"></i>Vedette
                                             </span>
                                         @endif
                                         @if($product->featured_types && is_array($product->featured_types) && count($product->featured_types) > 0)
                                             <div class="flex flex-wrap gap-1 justify-center">
                                                 @foreach($product->featured_types as $type)
                                                     @php
                                                         $typeLabels = [
                                                             'bestseller' => 'Meilleures ventes',
                                                             'popular' => 'Populaire',
                                                             'spotlight' => 'À la une'
                                                         ];
                                                         $typeColors = [
                                                             'bestseller' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                             'popular' => 'bg-purple-50 text-purple-700 border-purple-200',
                                                             'spotlight' => 'bg-orange-50 text-orange-700 border-orange-200'
                                                         ];
                                                     @endphp
                                                     <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $typeColors[$type] ?? 'bg-gray-50 text-gray-700 border-gray-200' }} border">
                                                         {{ $typeLabels[$type] ?? $type }}
                                                     </span>
                                                 @endforeach
                                             </div>
                                         @endif
                                     </div>
                                 </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-3">
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100 transition-colors duration-200"
                                           title="Modifier">
                                            <i class="fas fa-edit mr-1"></i>
                                            Modifier
                                        </a>
                                        <a href="{{ route('admin.products.show', $product) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-[#7a6b5f] bg-[#ffffff] bg-opacity-10 rounded-md hover:bg-opacity-20 transition-colors duration-200"
                                           title="Voir détails">
                                            <i class="fas fa-eye mr-1"></i>
                                            Voir
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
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
                                 <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-box text-2xl text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-500 text-lg font-medium">Aucun produit trouvé</p>
                                        <p class="text-gray-400 text-sm mt-1">Commencez par ajouter votre premier produit</p>
                                        <a href="{{ route('admin.products.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-md hover:bg-[#6a5b4f] transition-colors duration-200">
                                            <i class="fas fa-plus mr-2"></i>
                                            Ajouter un produit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($products->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Affichage de {{ $products->firstItem() ?? 0 }} à {{ $products->lastItem() ?? 0 }} sur {{ $products->total() }} résultats
                        </div>
                        <div class="flex items-center space-x-2">
                            @if($products->onFirstPage())
                                <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-200 rounded-md cursor-not-allowed">
                                    <i class="fas fa-chevron-left mr-1"></i>Précédent
                                </span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-md hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-chevron-left mr-1"></i>Précédent
                                </a>
                            @endif

                            <div class="flex items-center space-x-1">
                                @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                    @if($page == $products->currentPage())
                                        <span class="px-3 py-2 text-sm font-medium text-white bg-[#7a6b5f] border border-[#7a6b5f] rounded-md">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-md hover:bg-gray-50 transition-colors duration-200">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>

                            @if($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-md hover:bg-gray-50 transition-colors duration-200">
                                    Suivant<i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            @else
                                <span class="px-3 py-2 text-sm text-gray-400 bg-white border border-gray-200 rounded-md cursor-not-allowed">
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
