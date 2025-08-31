<div>
    <!-- Title & Subtitle -->
    <div class="pt-10 pb-2 text-center">
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-[#7a6b5f] mb-2">{{ $category->name }}</h1>
        <p class="text-[#8b7d72] text-base md:text-lg max-w-2xl mx-auto">
            {{ $category->description ?? 'Découvrez notre collection de produits luxueux et durables conçus pour mettre en valeur votre beauté unique.' }}
        </p>
    </div>

    <div class="container-arvea py-12">
        <!-- Search Bar -->
        <div class="flex justify-center mb-6">
            <div class="relative w-full max-w-xl">
                <input wire:model.live="search" type="text" placeholder="Chercher des produits..." class="form-input w-full pr-12 rounded-lg border border-gray-200 shadow-sm focus:ring-[#7a6b5f]" />
                <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-[#7a6b5f]">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 max-w-7xl mx-auto">
            <!-- Sidebar Filtres -->
            <aside class="w-full lg:w-1/4 mb-8 lg:mb-0">
                <div class="bg-gray-50 rounded-lg p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-[#7a6b5f]">Filtres</h2>
                        <button wire:click="resetFilters" class="text-xs text-gray-500 underline">Restaurer</button>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-[#7a6b5f] mb-3 uppercase">Catégories</h3>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" wire:model.live="selectedCategory" value="" class="mr-2 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                <span class="text-sm">Toutes les catégories</span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" wire:model.live="selectedCategory" value="{{ $cat->id }}" class="mr-2 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                    <span class="text-sm">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-[#7a6b5f] mb-3 uppercase">Types de Peau</h3>
                        <select wire:model.live="skinType" class="form-select w-full rounded border-gray-200 text-sm">
                            <option value="">Toutes les peaux</option>
                            <option value="seche">Peau sèche</option>
                            <option value="grasse">Peau grasse</option>
                            <option value="mixte">Peau mixte</option>
                            <option value="sensible">Peau sensible</option>
                        </select>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-[#7a6b5f] mb-3 uppercase">Prix</h3>
                        <input wire:model.live="priceRange" type="range" min="0" max="10000" step="100" class="w-full accent-[#7a6b5f]">
                        <div class="text-xs text-gray-500 mt-1 text-right">
                                                            <span>{{ formatPrice($priceRange) }}</span>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Grille produits -->
            <main class="w-full lg:w-3/4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                    <div class="mb-4 md:mb-0 text-gray-700 text-sm">
                        {{ $products->total() }} produits trouvés
                    </div>
                    <div>
                        <select class="form-select rounded border-gray-200 text-sm">
                            <option>Trier par</option>
                            <option>Prix croissant</option>
                            <option>Prix décroissant</option>
                            <option>Nom A-Z</option>
                            <option>Nom Z-A</option>
                        </select>
                    </div>
                </div>

                @if($products->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                                <div class="relative">
                                    <img src="{{ $product->image_path ? asset($product->image_path) : 'https://via.placeholder.com/300x300?text=' . urlencode($product->name) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-64 object-cover">
                                    
                                    <!-- Bestseller Badge -->
                                    @if($loop->index < 4)
                                        <div class="absolute top-3 left-3">
                                            <span class="bg-green-500 text-white text-xs font-semibold px-2 py-1 rounded">
                                                Bestseller
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="p-4">
                                    <div class="text-xs text-gray-500 mb-1 uppercase tracking-wide">
                                        {{ $product->category->name ?? 'CATÉGORIE' }}
                                    </div>
                                    <h3 class="font-semibold text-lg text-gray-800 mb-2">{{ $product->name }}</h3>
                                    
                                    <!-- Rating -->
                                    <div class="flex items-center mb-3">
                                        <div class="flex text-yellow-400">
                                            <i class="fas fa-star text-sm"></i>
                                            <i class="fas fa-star text-sm"></i>
                                            <i class="fas fa-star text-sm"></i>
                                            <i class="fas fa-star text-sm"></i>
                                            <i class="fas fa-star text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-600 ml-2">4.5 (0 revues)</span>
                                    </div>
                                    
                                    <div class="text-[#7a6b5f] font-bold text-lg mb-4">
                                        {{ formatPrice($product->price) }}
                                    </div>
                                    
                                    <div class="flex gap-2">
                                        <button class="flex-1 bg-[#7a6b5f] text-white py-2 px-4 rounded text-sm font-medium hover:bg-[#6a5b4f] transition-colors duration-200">
                                            Ajouter
                                        </button>
                                        <a href="{{ route('product.show', $product->slug) }}" class="flex-1 border border-[#7a6b5f] text-[#7a6b5f] py-2 px-4 rounded text-sm font-medium hover:bg-[#7a6b5f] hover:text-white transition-colors duration-200 text-center">
                                            Voir détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-[#f9f7f5] rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-search text-3xl text-[#7a6b5f]"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Aucun produit trouvé</h3>
                        <p class="text-gray-600 mb-6">Aucun produit disponible dans cette catégorie pour le moment.</p>
                        <a href="{{ route('categories') }}" class="inline-flex items-center px-4 py-2 border border-[#7a6b5f] text-[#7a6b5f] rounded hover:bg-[#7a6b5f] hover:text-white transition-colors duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>Voir toutes les catégories
                        </a>
                    </div>
                @endif

                <!-- Pagination centrée -->
                <div class="mt-12 flex justify-center">
                    {{ $products->links() }}
                </div>
            </main>
        </div>
    </div>
</div>
