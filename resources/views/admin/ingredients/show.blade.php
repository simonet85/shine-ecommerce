<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Détails de l'Ingrédient</h1>
                <p class="mt-1 text-sm text-gray-600">Informations complètes sur l'ingrédient</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.ingredients.edit', $ingredient) }}" 
                   class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.ingredients.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Details -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-start space-x-4">
                                                 <div class="flex-shrink-0 h-16 w-16 bg-[#7a6b5f] bg-opacity-10 rounded-xl flex items-center justify-center">
                             <i class="{{ $ingredient->icon ?? 'fas fa-leaf' }} text-[#7a6b5f] text-2xl"></i>
                         </div>
                        <div class="flex-1 min-w-0">
                            <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $ingredient->name }}</h2>
                            <div class="flex items-center space-x-4">
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $ingredient->active ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' }} border">
                                    {{ $ingredient->active ? 'Actif' : 'Inactif' }}
                                </span>
                                <span class="text-sm text-gray-500">
                                    Créé le {{ $ingredient->created_at->format('d/m/Y à H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-info-circle mr-2 text-[#7a6b5f]"></i>
                        Description
                    </h3>
                    <p class="text-gray-700 leading-relaxed">{{ $ingredient->description }}</p>
                </div>

                <!-- Benefits -->
                @if($ingredient->benefits)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-star mr-2 text-[#7a6b5f]"></i>
                        Bénéfices principaux
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $ingredient->benefits) as $benefit)
                            <span class="inline-flex px-3 py-1 text-sm font-medium bg-blue-50 text-blue-700 rounded-full border border-blue-200">
                                {{ trim($benefit) }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Associated Products -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-box mr-2 text-[#7a6b5f]"></i>
                        Produits associés ({{ $ingredient->products->count() }})
                    </h3>
                    
                    @if($ingredient->products->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($ingredient->products as $product)
                                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                    <div class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded-lg flex items-center justify-center">
                                        @if($product->image_path)
                                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="h-8 w-8 object-cover rounded">
                                        @else
                                            <i class="fas fa-image text-gray-400"></i>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->category->name ?? 'Sans catégorie' }}</p>
                                    </div>
                                    <a href="{{ route('admin.products.show', $product) }}" 
                                       class="text-[#7a6b5f] hover:text-[#6a5b4f] transition-colors duration-200">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-box text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-500">Aucun produit associé à cet ingrédient</p>
                            <p class="text-sm text-gray-400 mt-1">Cet ingrédient n'est utilisé dans aucun produit pour le moment</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-chart-bar mr-2 text-[#7a6b5f]"></i>
                        Statistiques
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Produits associés</span>
                            <span class="text-lg font-semibold text-gray-900">{{ $ingredient->products->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Statut</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $ingredient->active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                {{ $ingredient->active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Dernière modification</span>
                            <span class="text-sm text-gray-900">{{ $ingredient->updated_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-bolt mr-2 text-[#7a6b5f]"></i>
                        Actions rapides
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.ingredients.edit', $ingredient) }}" 
                           class="w-full flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                            <i class="fas fa-edit mr-3"></i>
                            Modifier l'ingrédient
                        </a>
                        <a href="{{ route('admin.products.create') }}" 
                           class="w-full flex items-center px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition-colors duration-200">
                            <i class="fas fa-plus mr-3"></i>
                            Créer un produit
                        </a>
                        <form action="{{ route('admin.ingredients.destroy', $ingredient) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet ingrédient ?')" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full flex items-center px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors duration-200">
                                <i class="fas fa-trash mr-3"></i>
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
