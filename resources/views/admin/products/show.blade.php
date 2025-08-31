<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Détails du Produit</h1>
                <p class="mt-1 text-sm text-gray-600">Informations complètes sur le produit</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center px-4 py-2 text-white rounded-lg transition-colors duration-200" style="background-color: #786b5c;" onmouseover="this.style.backgroundColor='#6a5b4f'" onmouseout="this.style.backgroundColor='#786b5c'">
                    <i class="fas fa-edit mr-2"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour
                </a>
            </div>
        </div>

        <!-- Product Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Informations de base</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit</label>
                            <p class="text-sm text-gray-900 font-medium">{{ $product->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $product->category ? $product->category->name : 'Sans catégorie' }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prix</label>
                            <p class="text-sm text-gray-900 font-semibold">{{ formatPrice($product->price) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-gray-50 text-gray-700 border border-gray-200">
                                {{ $product->stock }} unités
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Description</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>

                <!-- Ingrédients -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">
                        <i class="fas fa-leaf mr-2 text-[#7a6b5f]"></i>
                        Ingrédients
                    </h3>
                    
                    @if($product->ingredients || $product->ingredientRelations->count() > 0)
                        <div class="space-y-4">
                            @if($product->ingredients)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-700 mb-2">Description textuelle</h4>
                                    <p class="text-sm text-gray-700 leading-relaxed">{{ $product->ingredients }}</p>
                                </div>
                            @endif
                            
                            @if($product->ingredientRelations->count() > 0)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-700 mb-3">Ingrédients associés ({{ $product->ingredientRelations->count() }})</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach($product->ingredientRelations as $ingredient)
                                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                                <div class="flex-shrink-0 h-8 w-8 bg-[#7a6b5f] bg-opacity-10 rounded-lg flex items-center justify-center">
                                                    <i class="{{ $ingredient->icon ?? 'fas fa-leaf' }} text-[#7a6b5f] text-sm"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900">{{ $ingredient->name }}</p>
                                                    @if($ingredient->benefits)
                                                        <p class="text-xs text-gray-500">{{ Str::limit($ingredient->benefits, 50) }}</p>
                                                    @endif
                                                </div>
                                                <a href="{{ route('admin.ingredients.show', $ingredient) }}" 
                                                   class="text-[#7a6b5f] hover:text-[#6a5b4f] transition-colors duration-200">
                                                    <i class="fas fa-external-link-alt text-sm"></i>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-sm text-gray-400 italic">Aucun ingrédient spécifié</p>
                    @endif
                </div>

                <!-- Types de peau -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Types de peau compatibles</h3>
                    @if($product->skin_types && is_array($product->skin_types) && count($product->skin_types) > 0)
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->skin_types as $skinType)
                                @php
                                    $skinTypeLabels = [
                                        'normale' => 'Normale',
                                        'seche' => 'Sèche',
                                        'grasse' => 'Grasse',
                                        'mixte' => 'Mixte',
                                        'sensible' => 'Sensible',
                                        'mature' => 'Mature',
                                        'acneique' => 'Acnéique',
                                        'tous' => 'Tous types'
                                    ];
                                    $skinTypeColors = [
                                        'normale' => 'bg-green-50 text-green-700 border-green-200',
                                        'seche' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'grasse' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'mixte' => 'bg-orange-50 text-orange-700 border-orange-200',
                                        'sensible' => 'bg-pink-50 text-pink-700 border-pink-200',
                                        'mature' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'acneique' => 'bg-red-50 text-red-700 border-red-200',
                                        'tous' => 'bg-gray-50 text-gray-700 border-gray-200'
                                    ];
                                @endphp
                                <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $skinTypeColors[$skinType] ?? 'bg-gray-50 text-gray-700 border-gray-200' }} border">
                                    {{ $skinTypeLabels[$skinType] ?? $skinType }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400 italic">Aucun type de peau spécifié</p>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Product Image -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Image du produit</h3>
                    @if($product->image_path && file_exists(public_path($product->image_path)))
                        <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" 
                             class="w-full h-64 object-cover rounded-lg border border-gray-200">
                    @elseif($product->image_path)
                        <div class="w-full h-64 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-image text-4xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-500">Image non trouvée</p>
                                <p class="text-xs text-gray-400">Fichier manquant</p>
                            </div>
                        </div>
                    @else
                        <div class="w-full h-64 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-image text-4xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-500">Aucune image</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Status Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Statut</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Statut</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $product->active ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                <i class="fas {{ $product->active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                {{ $product->active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">En vedette</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $product->featured ? 'bg-yellow-50 text-yellow-700 border border-yellow-200' : 'bg-gray-50 text-gray-700 border border-gray-200' }}">
                                <i class="fas {{ $product->featured ? 'fa-star' : 'fa-star-o' }} mr-1"></i>
                                {{ $product->featured ? 'Oui' : 'Non' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Produits en vedette -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Types de mise en avant</h3>
                    @if($product->featured_types && is_array($product->featured_types) && count($product->featured_types) > 0)
                        <div class="space-y-2">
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
                                    $typeIcons = [
                                        'bestseller' => 'fa-trophy',
                                        'popular' => 'fa-heart',
                                        'spotlight' => 'fa-star'
                                    ];
                                @endphp
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                    <span class="text-sm font-medium text-gray-700">{{ $typeLabels[$type] ?? $type }}</span>
                                    <i class="fas {{ $typeIcons[$type] ?? 'fa-tag' }} text-sm text-gray-500"></i>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400 italic">Aucun type de mise en avant</p>
                    @endif
                </div>

                <!-- Product Meta -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Informations</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Slug</span>
                            <span class="text-sm text-gray-500 font-mono">{{ $product->slug }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Créé le</span>
                            <span class="text-sm text-gray-500">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Modifié le</span>
                            <span class="text-sm text-gray-500">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
