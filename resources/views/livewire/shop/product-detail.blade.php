<div class="bg-white min-h-screen">
    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-4">
        <div class="max-w-7xl mx-auto px-6">
            <nav class="text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-[#7a6b5f]">Accueil</a>
                <span class="mx-2">/</span>
                <a href="{{ route('shop.index') }}" class="hover:text-[#7a6b5f]">Boutique</a>
                <span class="mx-2">/</span>
                <a href="{{ route('categories') }}" class="hover:text-[#7a6b5f]">{{ $product->category->name ?? 'Catégorie' }}</a>
                <span class="mx-2">/</span>
                <span class="text-[#7a6b5f]">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <!-- Main Product Section -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Left Column - Product Image -->
            <div class="space-y-6">
                <div class="bg-gray-100 rounded-lg p-8 flex items-center justify-center">
                    <img src="{{ $product->image_path ? asset($product->image_path) : 'https://via.placeholder.com/500x600?text=' . urlencode($product->name) }}" 
                         alt="{{ $product->name }}" 
                         class="max-w-full h-auto max-h-96 object-contain">
                </div>
            </div>

            <!-- Right Column - Product Details -->
            <div class="space-y-6">
                <!-- Category -->
                <div class="text-sm text-gray-500 uppercase tracking-wide">
                    {{ $product->category->name ?? 'COLLAGEN REJUVENATING SERUM' }}
                </div>

                <!-- Product Name -->
                <h1 class="text-4xl font-bold text-[#7a6b5f] leading-tight">
                    {{ $product->name }}
                </h1>

                <!-- Rating -->
                <div class="flex items-center space-x-2">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-sm text-gray-500">(48 avis)</span>
                </div>

                <!-- Price -->
                <div class="text-3xl font-bold text-[#7a6b5f]">
                                                {{ formatPrice($product->price) }}
                </div>

                <!-- Stock Status -->
                <div class="flex items-center space-x-2">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-[#7a6b5f]">En stock (5 disponibles)</span>
                </div>

                <!-- Product Description -->
                <div class="text-gray-700 leading-relaxed">
                    <p>{{ $product->description ?? 'C\'est une formule constituée de 85% de gel d\'Aloe Vera natif qui permet de bénéficier des propriétés hydratante, nourrissante, adoucissante, apaisante et régénératrice de l\'Aloe Vera.' }}</p>
                </div>

                <!-- Quantity Selector -->
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-[#7a6b5f]">Quantité:</label>
                    <div class="flex items-center border border-gray-300 rounded-lg">
                        <button wire:click="decrementQuantity" class="px-3 py-2 hover:bg-gray-100">
                            <i class="fas fa-minus text-sm"></i>
                        </button>
                        <span class="px-4 py-2 border-x border-gray-300">{{ $quantity }}</span>
                        <button wire:click="incrementQuantity" class="px-3 py-2 hover:bg-gray-100">
                            <i class="fas fa-plus text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button wire:click="addToCart" class="flex-1 bg-[#7a6b5f] text-white py-3 px-6 rounded-lg font-medium hover:bg-[#6a5b4f] transition-colors duration-200 flex items-center justify-center space-x-2">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Ajouter au panier</span>
                    </button>
                    <button wire:click="addToWishlist" class="flex-1 border border-gray-300 text-gray-700 py-3 px-6 rounded-lg font-medium hover:bg-gray-50 transition-colors duration-200 flex items-center justify-center space-x-2 {{ $this->isInWishlist ? 'bg-red-50 border-red-300 text-red-700' : '' }}">
                        <i class="fas fa-heart {{ $this->isInWishlist ? 'text-red-500' : '' }}"></i>
                        <span>{{ $this->isInWishlist ? 'Retirer des favoris' : 'Ajouter à la liste de souhaits' }}</span>
                    </button>
                </div>

                <!-- Delivery & Returns Info -->
                <div class="space-y-3 pt-6 border-t border-gray-200">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-truck text-green-500"></i>
                        <span class="text-green-600 text-sm">Livraison gratuite dès 75.000 FCFA</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-undo text-gray-500"></i>
                        <span class="text-gray-600 text-sm">Retours possibles sous 30 jours</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-lock text-gray-500"></i>
                        <span class="text-gray-600 text-sm">Paiement 100% sécurisé</span>
                    </div>
                </div>

                <!-- Share Options -->
                <div class="flex items-center space-x-4 pt-6 border-t border-gray-200">
                    <span class="text-gray-600 text-sm">Partager :</span>
                    <a href="#" class="text-gray-500 hover:text-blue-600 transition-colors duration-200">
                        <i class="fab fa-facebook text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-blue-400 transition-colors duration-200">
                        <i class="fab fa-twitter text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-gray-700 transition-colors duration-200">
                        <i class="fas fa-envelope text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Ingredients Section -->
    @if($product->ingredientRelations->count() > 0 || $product->ingredients)
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-[#7a6b5f] text-center mb-12">Ingrédients Clés</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                @if($product->ingredientRelations->count() > 0)
                    @foreach($product->ingredientRelations as $ingredient)
                        <div class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 h-12 w-12 bg-[#7a6b5f] bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <i class="{{ $ingredient->icon ?? 'fas fa-leaf' }} text-[#7a6b5f] text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-[#7a6b5f] mb-2">{{ $ingredient->name }}</h3>
                                    <p class="text-gray-600 leading-relaxed">{{ $ingredient->benefits ?? $ingredient->description ?? 'Ingrédient naturel bénéfique pour la peau.' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @elseif($product->ingredients)
                    @php
                        $ingredients = array_map('trim', explode(',', $product->ingredients));
                        $ingredientDescriptions = [
                            'Aloe Vera' => 'Hydratant et apaisant pour la peau. Aide à calmer les irritations et favorise la régénération cellulaire.',
                            'Beurre de karité' => 'Hydratant et nourrissant pour la peau. Protège contre les agressions extérieures et améliore l\'élasticité.',
                            'Huile de jojoba' => 'Hydratante et régulatrice de sébum. Similaire au sébum naturel, elle équilibre la production de sébum.',
                            'Huile d\'argan' => 'Nourrissante et anti-âge pour la peau. Riche en vitamine E et acides gras essentiels.',
                            'Vitamine E' => 'Antioxydant et protecteur cutané. Protège contre les radicaux libres et le vieillissement prématuré.',
                            'Acide hyaluronique' => 'Hydratant et repulpant intense. Retient l\'eau dans la peau pour un effet repulpant immédiat.',
                            'Niacinamide' => 'Apaisant et régulateur de sébum. Réduit l\'inflammation et améliore la texture de la peau.',
                            'Peptides' => 'Anti-âge et régénérant cellulaire. Stimule la production de collagène pour une peau plus ferme.',
                            'Acide salicylique' => 'Exfoliant et purifiant. Pénètre les pores pour éliminer les impuretés et prévenir l\'acné.',
                            'Eau thermale' => 'Apaisante et hydratante. Calme les irritations et apporte des minéraux bénéfiques.',
                            'Huile de rose musquée' => 'Régénérante et anti-âge. Aide à réduire les cicatrices et les taches pigmentaires.',
                            'Vitamine C' => 'Antioxydant et éclaircissant. Stimule la production de collagène et unifie le teint.',
                            'Acide glycolique' => 'Exfoliant et anti-âge. Améliore la texture de la peau et réduit l\'apparence des rides.',
                            'Glycérine' => 'Hydratant et humectant. Attire l\'humidité de l\'air vers la peau pour une hydratation durable.',
                            'Panthénol' => 'Apaisant et réparateur. Accélère la cicatrisation et renforce la barrière cutanée.',
                            'Huile de coco' => 'Nourrissante et antibactérienne. Hydrate en profondeur et protège la peau.',
                            'Huile d\'amande douce' => 'Adoucissante et nourrissante. Idéale pour les peaux sensibles et sèches.',
                            'Extrait de camomille' => 'Apaisant et anti-inflammatoire. Calme les irritations et les rougeurs.',
                            'Extrait de calendula' => 'Cicatrisant et apaisant. Aide à réparer la peau endommagée.',
                            'Huile essentielle de lavande' => 'Apaisante et antibactérienne. Calme l\'esprit et la peau.',
                            'Extrait de thé vert' => 'Antioxydant et anti-inflammatoire. Protège contre les radicaux libres.',
                            'Kératine' => 'Réparatrice et protectrice. Renforce la structure capillaire et cutanée.',
                            'Collagène' => 'Anti-âge et repulpant. Améliore la fermeté et l\'élasticité de la peau.',
                            'Élastine' => 'Anti-âge et raffermissant. Maintient la souplesse et la résistance de la peau.',
                            'Acide lactique' => 'Exfoliant doux et hydratant. Améliore la texture sans irriter.',
                            'Allantoïne' => 'Apaisante et cicatrisante. Accélère la régénération cellulaire.',
                            'Bisabolol' => 'Apaisant et anti-inflammatoire. Calme les peaux sensibles et irritées.',
                            'Acide azélaïque' => 'Anti-acné et éclaircissant. Réduit l\'inflammation et unifie le teint.',
                            'Rétinol' => 'Anti-âge et régénérant. Stimule le renouvellement cellulaire et réduit les rides.',
                            'Acide tranexamique' => 'Éclaircissant et anti-taches. Réduit l\'hyperpigmentation.',
                            'Niacinamide' => 'Apaisant et régulateur de sébum. Améliore la texture et réduit les pores.',
                            'Zinc PCA' => 'Régulateur de sébum et anti-inflammatoire. Idéal pour les peaux mixtes à grasses.',
                            'Cuivre PCA' => 'Anti-âge et régénérant. Stimule la production de collagène et d\'élastine.',
                            'Magnésium PCA' => 'Hydratant et apaisant. Maintient l\'équilibre hydrique de la peau.',
                            'Sélénium' => 'Antioxydant et protecteur. Protège contre les dommages environnementaux.',
                            'Manganèse PCA' => 'Anti-inflammatoire et apaisant. Calme les irritations cutanées.'
                        ];
                    @endphp
                    @foreach($ingredients as $ingredient)
                        <div class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 h-12 w-12 bg-[#7a6b5f] bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-leaf text-[#7a6b5f] text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-[#7a6b5f] mb-2">{{ $ingredient }}</h3>
                                    <p class="text-gray-600 leading-relaxed">{{ $ingredientDescriptions[$ingredient] ?? 'Ingrédient naturel bénéfique pour la peau.' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Associated Skin Types Section -->
    @if($product->skin_types && is_array($product->skin_types) && count($product->skin_types) > 0)
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-[#7a6b5f] text-center mb-12">Types de Peau Associés</h2>
            <div class="flex flex-wrap justify-center gap-4">
                @php
                    $skinTypeLabels = [
                        'normale' => 'Peau normale',
                        'seche' => 'Peau sèche',
                        'grasse' => 'Peau grasse',
                        'mixte' => 'Peau mixte',
                        'sensible' => 'Peau sensible',
                        'mature' => 'Peau mature',
                        'acneique' => 'Peau acnéique',
                        'tous' => 'Tous types'
                    ];
                @endphp
                @foreach($product->skin_types as $skinType)
                    <span class="bg-[#7a6b5f] text-white px-6 py-3 rounded-lg font-medium">
                        {{ $skinTypeLabels[$skinType] ?? ucfirst($skinType) }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Similar Products Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-[#7a6b5f] text-center mb-12">Produits Similaires</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($similarProducts as $similarProduct)
                <a href="{{ route('product.show', $similarProduct->slug) }}" class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300 group">
                    <div class="relative overflow-hidden h-48">
                        <img src="{{ $similarProduct->image_path ? asset($similarProduct->image_path) : 'https://via.placeholder.com/200x200?text=' . urlencode($similarProduct->name) }}" 
                             alt="{{ $similarProduct->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-semibold text-lg text-[#7a6b5f] mb-2 group-hover:text-[#6a5b4f] transition-colors duration-200 flex-1">{{ $similarProduct->name }}</h3>
                        <div class="text-lg font-bold text-[#7a6b5f] mb-3">
                                                            {{ formatPrice($similarProduct->price) }}
                        </div>
                        <div class="mt-3">
                            <span class="text-sm text-gray-500 group-hover:text-[#7a6b5f] transition-colors duration-200">Voir détails →</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
