<div>
    <!-- Hero Section -->
    <section class="hero-section bg-gradient-hero">
        <div class="bg-black bg-opacity-50 p-12 rounded-md md:p-16">
            <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mb-6 md:mb-12">
                Découvrez Nos Produits
            </h1>
            <p class="text-white/80 max-w-3xl mx-auto leading-relaxed md:text-2xl md:leading-relaxed md:max-w-2xl">
                Explorez notre collection de cosmétiques luxueux, conçus pour améliorer votre beauté naturelle.
        </p>
    </div>
    </section>

    <div class="container-arvea py-12">
        <!-- Search Bar -->
        <div class="flex justify-center mb-12">
            <div class="relative w-full max-w-md">
                <input
                    wire:model.live.debounce.500ms="search"
                    type="text"
                    placeholder="Rechercher des produits..."
                    class="form-input pr-12"
                />
                <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-[#7a6b5f]">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <!-- Main Content with Sidebar -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <aside class="w-full lg:w-1/4">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                    <h2 class="text-xl font-bold mb-6 text-[#7a6b5f] border-b border-gray-100 pb-4">
                        <i class="fas fa-filter mr-2"></i>
                        Filtres
                    </h2>

                    <!-- Category Filter -->
                    <div class="mb-8">
                        <h3 class="font-semibold mb-4 text-gray-800 flex items-center">
                            <i class="fas fa-tags mr-2 text-[#7a6b5f]"></i>
                            Catégories
                        </h3>
                        <div class="space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input 
                                    type="radio" 
                                    name="category_filter"
                                    wire:model.live="selectedCategory" 
                                    value="" 
                                    class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]"
                                >
                                <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">
                                    Toutes les catégories
                                </span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center cursor-pointer group">
                                    <input 
                                        type="radio" 
                                        name="category_filter"
                                        wire:model.live="selectedCategory" 
                                        value="{{ $category->id }}" 
                                        class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]"
                                    >
                                    <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">
                                        {{ $category->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Price Range Filter -->
                    <div class="mb-8">
                        <h3 class="font-semibold mb-4 text-gray-800 flex items-center">
                            <i class="fas fa-money-bill-wave mr-2 text-[#7a6b5f]"></i>
                            Fourchette de prix
                        </h3>
                        <div class="space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="price_filter" wire:model.live="priceRange" value="" class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">Tous les prix</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="price_filter" wire:model.live="priceRange" value="0-20" class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">0 FCFA - 20.000 FCFA</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="price_filter" wire:model.live="priceRange" value="20-50" class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">20.000 FCFA - 50.000 FCFA</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="price_filter" wire:model.live="priceRange" value="50+" class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">50.000 FCFA et plus</span>
                            </label>
                        </div>
                    </div>

                    <!-- Sort Options -->
                    <div class="mb-8">
                        <h3 class="font-semibold mb-4 text-gray-800 flex items-center">
                            <i class="fas fa-sort mr-2 text-[#7a6b5f]"></i>
                            Trier par
                        </h3>
                        <select wire:model.live="sortBy" class="form-select">
                            <option value="">Pertinence</option>
                            <option value="price-asc">Prix croissant</option>
                            <option value="price-desc">Prix décroissant</option>
                            <option value="name">Nom A-Z</option>
                            <option value="newest">Plus récents</option>
                        </select>
                    </div>
                    
                    <!-- Stock Filter -->
                    <div class="mb-8">
                        <h3 class="font-semibold mb-4 text-gray-800 flex items-center">
                            <i class="fas fa-box mr-2 text-[#7a6b5f]"></i>
                            Disponibilité
                        </h3>
                        <div class="space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" wire:model.live="inStockOnly" class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">En stock uniquement</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" wire:model.live="freeShippingOnly" class="mr-3 text-[#7a6b5f] focus:ring-[#7a6b5f]">
                                <span class="text-sm group-hover:text-[#7a6b5f] transition-colors duration-200">Livraison gratuite</span>
                            </label>
                        </div>
                    </div>

                    <!-- Clear Filters -->
                    <button wire:click="resetFilters" class="w-full btn btn-secondary text-sm" wire:loading.attr="disabled" wire:target="resetFilters">
                        <div wire:loading.remove wire:target="resetFilters">
                            <i class="fas fa-refresh mr-2"></i>
                            Réinitialiser les filtres
                        </div>
                        <div wire:loading wire:target="resetFilters" class="flex items-center justify-center">
                            <div class="loading-spinner-sm mr-2"></div>
                            <span>Réinitialisation...</span>
                        </div>
                    </button>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="w-full lg:w-3/4">
                
                <!-- Results Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-[#7a6b5f]">
                            {{ $products->total() }} produit(s) trouvé(s)
                        </h2>
                        @if($selectedCategory)
                            <p class="text-[#8b7d72] text-sm mt-1">
                                Catégorie: {{ $categories->find($selectedCategory)->name ?? '' }}
                            </p>
                        @endif
                    </div>
                    
                    <div class="flex items-center space-x-4 mt-4 sm:mt-0">
                        <!-- Products per page -->
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-600">Par page:</span>
                            <select wire:model.live="perPage" class="form-select text-sm w-20">
                                <option value="6">6</option>
                                <option value="12">12</option>
                                <option value="24">24</option>
                                <option value="48">48</option>
                            </select>
                        </div>
                        
                        <!-- View mode toggle -->
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-600">Affichage:</span>
                            <button 
                                wire:click="toggleViewMode"
                                class="p-2 rounded-lg transition-colors duration-200 {{ $viewMode === 'grid' ? 'bg-[#7a6b5f] text-white' : 'bg-[#f9f7f5] hover:bg-[#e7e5e0] text-[#7a6b5f]' }}"
                                title="Vue grille"
                            >
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button 
                                wire:click="toggleViewMode"
                                class="p-2 rounded-lg transition-colors duration-200 {{ $viewMode === 'list' ? 'bg-[#7a6b5f] text-white' : 'bg-[#f9f7f5] hover:bg-[#e7e5e0] text-[#7a6b5f]' }}"
                                title="Vue liste"
                            >
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Grid/List -->
                @if($products->count() > 0)
                    <div class="{{ $viewMode === 'grid' ? 'grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8' : 'space-y-6' }} mb-16 relative">
                        <!-- Products Loading Overlay -->
                        <div class="absolute inset-0 bg-white bg-opacity-90 z-20 flex items-center justify-center" wire:loading wire:target="selectedCategory, priceRange, sortBy, inStockOnly, freeShippingOnly, search, resetFilters, nextPage, previousPage, gotoPage">
                            <div class="flex items-center space-x-4 bg-white rounded-xl shadow-2xl px-8 py-6 border border-gray-100">
                                <div class="loading-spinner-lg"></div>
                                <div class="text-center">
                                    <span class="text-[#7a6b5f] font-semibold text-lg block">
                                        @if(request()->has('page') || $products->currentPage() > 1)
                                            Chargement de la page
                                        @else
                                            Chargement des produits
                                        @endif
                                    </span>
                                    <span class="text-gray-500 text-sm">Veuillez patienter...</span>
                                </div>
                            </div>
                        </div>
                        @foreach($products as $product)
                            @if($viewMode === 'list')
                                <!-- List View -->
                                <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 overflow-hidden group mb-4">
                                    <div class="flex items-center p-6">
                                        <!-- Product Image -->
                                        <div class="relative w-16 h-16 flex-shrink-0 mr-4">
                                            <img
                                                src="{{ $product->image_path ? asset($product->image_path) : 'https://via.placeholder.com/400x300?text=' . urlencode($product->name) }}"
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover rounded-lg transition-transform duration-300 group-hover:scale-105"
                                            />
                                            
                                            <!-- Stock Badge -->
                                            @if($product->stock <= 5 && $product->stock > 0)
                                                <div class="absolute -top-1 -left-1">
                                                    <span class="inline-flex items-center px-2 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-sm">
                                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                                        {{ $product->stock }}
                                                    </span>
                                                </div>
                                            @endif
                                            
                                            <!-- Featured Types Badges -->
                                            @if($product->featured_types && is_array($product->featured_types) && count($product->featured_types) > 0)
                                                <div class="absolute -top-1 -right-1 flex flex-col gap-1">
                                                    @foreach($product->featured_types as $type)
                                                        @php
                                                            $typeLabels = [
                                                                'bestseller' => 'Meilleures ventes',
                                                                'popular' => 'Populaire',
                                                                'spotlight' => 'À la une'
                                                            ];
                                                            $typeColors = [
                                                                'bestseller' => 'bg-blue-500 text-[#786b5c]',
                                                                'popular' => 'bg-purple-500 text-[#786b5c]',
                                                                'spotlight' => 'bg-orange-500 text-[#786b5c]'
                                                            ];
                                                            $typeIcons = [
                                                                'bestseller' => 'fas fa-fire',
                                                                'popular' => 'fas fa-star',
                                                                'spotlight' => 'fas fa-crown'
                                                            ];
                                                        @endphp
                                                        <span class="inline-flex items-center px-2 py-1 {{ $typeColors[$type] ?? 'bg-gray-500 text-[#786b5c]' }} text-xs font-bold rounded-full shadow-sm">
                                                            <i class="{{ $typeIcons[$type] ?? 'fas fa-tag' }} mr-1"></i>
                                                            {{ $typeLabels[$type] ?? $type }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            
                                            <!-- Quick Actions Overlay -->
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300 rounded-lg flex items-center justify-center">
                                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex space-x-1">
                                                    <button 
                                                        wire:click="toggleWishlist({{ $product->id }})"
                                                        class="w-8 h-8 bg-white rounded-full flex items-center justify-center hover:bg-gray-50 transition-all duration-200 shadow-sm transform hover:scale-110"
                                                        title="{{ in_array($product->id, session('wishlist', [])) ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                                        wire:loading.attr="disabled"
                                                        wire:target="toggleWishlist({{ $product->id }})"
                                                    >
                                                        <i class="fas fa-heart text-xs {{ in_array($product->id, session('wishlist', [])) ? 'text-red-500' : 'text-[#7a6b5f]' }}"></i>
                                                    </button>
                                                    <a 
                                                        href="{{ route('product.show', $product->slug) }}"
                                                        class="w-8 h-8 bg-white rounded-full flex items-center justify-center hover:bg-gray-50 transition-all duration-200 shadow-sm transform hover:scale-110"
                                                        title="Voir le produit"
                                                    >
                                                        <i class="fas fa-eye text-xs text-[#7a6b5f]"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Product Info -->
                                        <div class="flex-1 min-w-0">
                                            <!-- Header -->
                                            <div class="flex items-start justify-between mb-3">
                                                <div class="flex-1">
                                                    @if($product->category)
                                                        <span class="inline-block px-2 py-1 bg-[#f9f7f5] text-[#7a6b5f] text-xs uppercase tracking-wide font-semibold rounded-md mb-2">
                                                            {{ $product->category->name }}
                                                        </span>
                                                    @endif
                                                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#7a6b5f] transition-colors duration-200 mb-1">
                                                        {{ $product->name }}
                                                    </h3>
                                                </div>
                                                
                                                <!-- Price -->
                                                <div class="text-right ml-4">
                                                    <span class="text-xl font-bold text-[#7a6b5f]">
                                                        {{ formatPrice($product->price) }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Description -->
                                            <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                                                {{ Str::limit($product->description, 100) }}
                                            </p>

                                            <!-- Footer -->
                                            <div class="flex items-center justify-between">
                                                <!-- Stock Status & Featured Types -->
                                                <div class="flex items-center space-x-4">
                                                    @if($product->stock > 0)
                                                        <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                                            <i class="fas fa-check-circle mr-1"></i>
                                                            En stock
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                                                            <i class="fas fa-times-circle mr-1"></i>
                                                            Rupture
                                                        </span>
                                                    @endif
                                                    
                                                    <!-- Featured Types -->
                                                    @if($product->featured_types && is_array($product->featured_types) && count($product->featured_types) > 0)
                                                        <div class="flex items-center space-x-2">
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
                                                                        'bestseller' => 'fas fa-fire',
                                                                        'popular' => 'fas fa-star',
                                                                        'spotlight' => 'fas fa-crown'
                                                                    ];
                                                                @endphp
                                                                <span class="inline-flex items-center px-2 py-1 {{ $typeColors[$type] ?? 'bg-gray-50 text-gray-700 border-gray-200' }} text-xs font-semibold rounded-full border">
                                                                    <i class="{{ $typeIcons[$type] ?? 'fas fa-tag' }} mr-1"></i>
                                                                    {{ $typeLabels[$type] ?? $type }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Action Buttons -->
                                                <div class="flex items-center space-x-2">
                                                    @php
                                                        $isOutOfStock = $product->stock <= 0;
                                                        $buttonTitle = $isOutOfStock ? 'Produit indisponible' : 'Ajouter ' . $product->name . ' au panier';
                                                        $buttonText = $isOutOfStock ? 'Indisponible' : 'Ajouter';
                                                    @endphp
                                                    
                                                    <button
                                                        wire:click="addToCart({{ $product->id }})"
                                                        {{ $isOutOfStock ? 'disabled' : '' }}
                                                        class="px-4 py-2 bg-[#7a6b5f] text-white text-sm font-semibold rounded-lg hover:bg-[#655b51] transition-all duration-200 {{ $isOutOfStock ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                        {{ $isOutOfStock ? 'aria-disabled="true"' : '' }}
                                                        title="{{ $buttonTitle }}"
                                                        wire:loading.attr="disabled"
                                                        wire:target="addToCart({{ $product->id }})"
                                                    >
                                                        <div wire:loading.remove wire:target="addToCart({{ $product->id }})" class="flex items-center">
                                                            <i class="fas fa-shopping-cart mr-2"></i>
                                                            {{ $buttonText }}
                                                        </div>
                                                        <div wire:loading wire:target="addToCart({{ $product->id }})" class="flex items-center">
                                                            <div class="loading-spinner-sm mr-2"></div>
                                                            <span>...</span>
                                                        </div>
                                                    </button>

                                                    <a 
                                                        href="{{ route('product.show', $product->slug) }}"
                                                        class="px-3 py-2 border border-[#7a6b5f] text-[#7a6b5f] text-sm font-semibold rounded-lg hover:bg-[#7a6b5f] hover:text-white transition-all duration-200"
                                                        title="Voir les détails"
                                                    >
                                                        <i class="fas fa-eye mr-1"></i>
                                                        Détails
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Grid View -->
                                <div class="product-card group">
                                    <!-- Product Image -->
                                    <div class="relative overflow-hidden">
                                        <img
                                            src="{{ $product->image_path ? asset($product->image_path) : 'https://via.placeholder.com/400x300?text=' . urlencode($product->name) }}"
                                             alt="{{ $product->name }}" 
                                            class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110"
                                        />
                                        
                                        <!-- Overlay with actions -->
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300">
                                            <div class="absolute top-4 right-4 flex flex-col gap-2">
                                                <!-- Wishlist Button -->
                                                <button 
                                                    wire:click="toggleWishlist({{ $product->id }})"
                                                    class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center hover:bg-white transition-all duration-200 transform hover:scale-110"
                                                    title="{{ in_array($product->id, session('wishlist', [])) ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                                >
                                                    <i class="fas fa-heart text-[#7a6b5f] text-sm {{ in_array($product->id, session('wishlist', [])) ? 'text-red-500' : '' }}"></i>
                                                </button>
                                                <!-- Quick View Button -->
                                                <a 
                                                    href="{{ route('product.show', $product->slug) }}"
                                                    class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center hover:bg-white transition-all duration-200 transform hover:scale-110"
                                                    title="Voir le produit"
                                                >
                                                    <i class="fas fa-eye text-[#7a6b5f] text-sm"></i>
                                                </a>
                                            </div>
                                            
                                            <!-- Stock Badge -->
                                            @if($product->stock <= 5 && $product->stock > 0)
                                                <div class="absolute top-4 left-4">
                                                    <span class="badge badge-primary">Plus que {{ $product->stock }} en stock</span>
                                                </div>
                                            @endif
                                            
                                            <!-- Featured Types Badges -->
                                            @if($product->featured_types && is_array($product->featured_types) && count($product->featured_types) > 0)
                                                <div class="absolute top-4 left-4 flex flex-col gap-1">
                                                    @foreach($product->featured_types as $type)
                                                        @php
                                                            $typeLabels = [
                                                                'bestseller' => 'Meilleures ventes',
                                                                'popular' => 'Populaire',
                                                                'spotlight' => 'À la une'
                                                            ];
                                                            $typeColors = [
                                                                'bestseller' => 'bg-blue-500 text-[#786b5c]',
                                                                'popular' => 'bg-purple-500 text-[#786b5c]',
                                                                'spotlight' => 'bg-orange-500 text-[#786b5c]'
                                                            ];
                                                            $typeIcons = [
                                                                'bestseller' => 'fas fa-fire',
                                                                'popular' => 'fas fa-star',
                                                                'spotlight' => 'fas fa-crown'
                                                            ];
                                                        @endphp
                                                        <span class="inline-flex items-center px-2 py-1 {{ $typeColors[$type] ?? 'bg-gray-500 text-[#786b5c]' }} text-xs font-bold rounded-full shadow-sm">
                                                            <i class="{{ $typeIcons[$type] ?? 'fas fa-tag' }} mr-1"></i>
                                                            {{ $typeLabels[$type] ?? $type }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Product Info -->
                                    <div class="p-4">
                                        <!-- Category -->
                                        @if($product->category)
                                            <div class="mb-2">
                                                <span class="text-xs text-[#8b7d72] uppercase tracking-wide font-medium">
                                                    {{ $product->category->name }}
                                                </span>
                                            </div>
                                        @endif

                                        <!-- Product Name -->
                                        <h3 class="text-lg font-semibold mb-2 text-gray-800 group-hover:text-[#7a6b5f] transition-colors duration-200">
                                            {{ $product->name }}
                                        </h3>

                                        <!-- Description -->
                                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                            {{ Str::limit($product->description, 80) }}
                                        </p>

                                        <!-- Price and Stock -->
                                        <div class="flex items-center justify-between mb-4">
                                            <div>
                                                <span class="text-xl font-bold text-[#7a6b5f]">
                                                    {{ formatPrice($product->price) }}
                                                </span>
                                        </div>
                                            <div class="flex items-center gap-2">
                                                @if($product->stock > 0)
                                                    <span class="text-sm text-green-600 flex items-center">
                                                        <i class="fas fa-check-circle mr-1"></i>
                                                        En stock
                                                    </span>
                                                @else
                                                    <span class="text-sm text-red-600 flex items-center">
                                                        <i class="fas fa-times-circle mr-1"></i>
                                                        Rupture
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="flex gap-3">
                                            <!-- Add to Cart Button -->
                                            @php
                                                $isOutOfStock = $product->stock <= 0;
                                                $buttonClass = 'flex-1 btn btn-primary';
                                                if ($isOutOfStock) {
                                                    $buttonClass .= ' opacity-50 cursor-not-allowed';
                                                }
                                                $buttonTitle = $isOutOfStock ? 'Produit indisponible' : 'Ajouter ' . $product->name . ' au panier';
                                                $buttonText = $isOutOfStock ? 'Indisponible' : 'Ajouter';
                                            @endphp
                                            
                                            <button
                                                wire:click="addToCart({{ $product->id }})"
                                                {{ $isOutOfStock ? 'disabled' : '' }}
                                                class="{{ $buttonClass }}"
                                                {{ $isOutOfStock ? 'aria-disabled="true"' : '' }}
                                                title="{{ $buttonTitle }}"
                                                wire:loading.attr="disabled"
                                                wire:target="addToCart({{ $product->id }})"
                                            >
                                                <div wire:loading.remove wire:target="addToCart({{ $product->id }})">
                                                    <i class="fas fa-shopping-cart mr-2"></i>
                                                    {{ $buttonText }}
                                                </div>
                                                <div wire:loading wire:target="addToCart({{ $product->id }})" class="flex items-center">
                                                    <div class="loading-spinner-sm mr-2"></div>
                                                    <span>Ajout...</span>
                                                </div>
                                            </button>

                                            <!-- Wishlist Button -->
                                            @php
                                                $isInWishlist = in_array($product->id, session('wishlist', []));
                                                $heartClass = 'fas fa-heart text-[#7a6b5f] transition-colors duration-200';
                                                if ($isInWishlist) {
                                                    $heartClass .= ' text-red-500';
                                                }
                                                $wishlistTitle = $isInWishlist ? 'Retirer des favoris' : 'Ajouter aux favoris';
                                                $tooltipText = $isInWishlist ? 'Retirer des favoris' : 'Ajouter aux favoris';
                                            @endphp
                                            
                                            <button 
                                                wire:click="toggleWishlist({{ $product->id }})"
                                                class="w-12 h-12 bg-[#f9f7f5] rounded-lg flex items-center justify-center hover:bg-[#e7e5e0] transition-all duration-200 group relative"
                                                title="{{ $wishlistTitle }}"
                                                wire:loading.attr="disabled"
                                                wire:target="toggleWishlist({{ $product->id }})"
                                            >
                                                <div wire:loading.remove wire:target="toggleWishlist({{ $product->id }})">
                                                    <i class="{{ $heartClass }}"></i>
                                                </div>
                                                <div wire:loading wire:target="toggleWishlist({{ $product->id }})">
                                                    <div class="loading-spinner-sm"></div>
                                                </div>
                                                
                                                <!-- Tooltip -->
                                                <span class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap">
                                                    {{ $tooltipText }}
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12 flex justify-center">
                        <div class="flex items-center gap-4">
                            <!-- Previous Button -->
                            @if($products->onFirstPage())
                                <button class="btn btn-secondary opacity-50 cursor-not-allowed" disabled>Précédent</button>
                            @else
                                <button class="btn btn-secondary" wire:click="previousPage">Précédent</button>
                            @endif

                            <!-- Page Numbers -->
                            <nav class="flex items-center space-x-2">
                                @for ($page = 1; $page <= $products->lastPage(); $page++)
                                    <button
                                        class="px-3 py-1 rounded-full border text-sm focus:outline-none transition-colors duration-200 {{ $products->currentPage() == $page ? 'bg-[#7a6b5f] text-white' : 'bg-white text-[#7a6b5f] hover:bg-[#f9f7f5]' }}"
                                        wire:click="gotoPage({{ $page }})"
                                        @if($products->currentPage() == $page) disabled @endif
                                    >
                                        {{ $page }}
                                    </button>
                                @endfor
                            </nav>

                            <!-- Next Button -->
                            @if($products->hasMorePages())
                                <button class="btn btn-primary" wire:click="nextPage">Suivant</button>
                            @else
                                <button class="btn btn-primary opacity-50 cursor-not-allowed" disabled>Suivant</button>
                            @endif
                        </div>
                    </div>


                @else
                    <!-- Empty State -->
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-[#f9f7f5] rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-search text-3xl text-[#7a6b5f]"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Aucun produit trouvé</h3>
                        <p class="text-gray-600 mb-6">
                            Essayez de modifier vos critères de recherche ou de parcourir toutes nos catégories.
                        </p>
                        <button wire:click="$set('search', '')" class="btn btn-secondary">
                            <i class="fas fa-refresh mr-2"></i>
                            Réinitialiser les filtres
                        </button>
                    </div>
                @endif
            </main>
        </div>
    </div>


</div>
