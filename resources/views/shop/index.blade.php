<x-layouts.app>
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/arvea-marketplace.jpg') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/40"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-6">
            <h1 class="font-serif text-5xl md:text-7xl font-bold mb-8">
                Découvrez votre éclat naturel
            </h1>
            <p class="text-xl md:text-2xl mb-12 max-w-3xl mx-auto leading-relaxed">
                Des cosmétiques luxueux et durables conçus pour mettre en valeur votre beauté unique. 
                Découvrez la différence Arvéa.
            </p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary text-lg px-8 py-4">
                Découvrir nos produits
            </a>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center mb-16">
                <button class="text-[#7a6b5f] text-sm font-medium mb-4 hover:text-[#493f35] transition-colors duration-200">
                    Explorez nos catégories
                </button>
                <h2 class="section-title">Découvrez nos catégories</h2>
                <p class="section-subtitle">
                    Naviguez dans nos catégories de produits pour trouver ce qui vous convient le mieux.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($categories as $category)
                <!-- Category Card -->
                <div class="card hover-lift group">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('images/categories/' . strtolower(str_replace(' ', '-', $category->name)) . '.jpg') }}" 
                             alt="{{ $category->name }}" 
                             class="w-full h-64 object-cover"
                             onerror="this.src='https://images.unsplash.com/photo-1556228720-195a672e8a03?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'">
                        <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition-all duration-300"></div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-600 mb-4">{{ $category->description ?? 'Produits ' . strtolower($category->name) }}</p>
                        <a href="{{ route('category.show', $category->slug) }}" class="inline-block bg-[#7a6b5f] text-white px-6 py-3 rounded-lg font-medium hover:bg-[#6a5b4f] transition-colors duration-200 w-full text-center">Explorer</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Popular Products Section -->
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="text-center mb-16">
                <h2 class="section-title">Découvrez nos produits populaires</h2>
                <p class="section-subtitle">
                    Explorez nos produits populaires et trouvez celui qui correspond le mieux à vos besoins.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                @foreach($products as $product)
                <!-- Product Card -->
                <div class="product-card group">
                    <div class="relative overflow-hidden">
                        <img src="{{ $product->image_path ? asset($product->image_path) : 'https://via.placeholder.com/500x600?text=' . urlencode($product->name) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300">
                            <div class="absolute top-4 right-4 flex flex-col gap-2">
                                <button onclick="addToCart({{ $product->id }})" class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center hover:bg-white transition-all duration-200 transform hover:scale-110">
                                    <i class="fas fa-shopping-cart text-[#7a6b5f] text-sm"></i>
                                </button>
                                <a href="{{ route('product.show', $product->slug) }}" class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center hover:bg-white transition-all duration-200 transform hover:scale-110">
                                    <i class="fas fa-eye text-[#7a6b5f] text-sm"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-2 text-gray-800">{{ $product->name }}</h3>
                        <p class="text-2xl font-bold text-[#7a6b5f] mb-4">{{ formatPrice($product->price) }}</p>
                        <div class="flex gap-2">
                            <button onclick="addToCart({{ $product->id }})" class="flex-1 bg-[#7a6b5f] text-white py-3 px-4 rounded-lg font-medium hover:bg-[#6a5b4f] transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart mr-2"></i>
                                Ajouter
                            </button>
                            <a href="{{ route('product.show', $product->slug) }}" class="w-12 h-12 bg-[#f9f7f5] rounded-lg flex items-center justify-center hover:bg-[#e7e5e0] transition-colors duration-200">
                                <i class="fas fa-eye text-[#7a6b5f]"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center">
                <a href="{{ route('shop.index') }}" class="btn btn-primary text-lg px-8 py-4">
                    Voir tous les produits
                </a>
            </div>
        </div>
    </section>

    <!-- Brand Story Section -->
    <section class="py-20 bg-gradient-arvea relative">
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/40"></div>
        <div class="container-arvea relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <h2 class="text-4xl md:text-5xl font-serif font-bold mb-8">
                        Conçus avec la nature, pensés pour vous
                    </h2>
                    <p class="text-lg mb-8 leading-relaxed">
                        Fondée en 2010 par Emma Laurent, Arvéa est née d'une vision simple : créer des cosmétiques 
                        qui s'harmonisent parfaitement avec votre peau et la nature. Chaque produit est conçu avec 
                        des ingrédients éthiquement sourcés et durables, respectant à la fois votre beauté naturelle 
                        et notre planète.
                    </p>
                    <blockquote class="text-xl italic mb-8 border-l-4 border-white/30 pl-6">
                        "La beauté doit sublimer, non masquer votre vrai moi."
                    </blockquote>
                    <p class="text-sm opacity-80">- Emma Laurent, Fondatrice</p>
                    <a href="{{ route('about') }}" class="inline-block bg-transparent text-white border-2 border-white px-8 py-3 rounded-lg font-medium hover:bg-white hover:text-[#7a6b5f] transition-colors duration-200 mt-8">
                        Lire notre histoire
                    </a>
                </div>
                <div class="hidden lg:block">
                    <!-- Background image would be set via CSS -->
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="text-center mb-16">
                <h2 class="section-title">Ce que disent nos clients</h2>
                <p class="section-subtitle">
                    Lisez les témoignages de clients qui ont intégré les produits Arvéa à leur routine beauté quotidienne.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="card p-8 text-center">
                    <div class="flex justify-center mb-4">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 italic">
                        "Je ne me suis jamais sentie aussi bien dans ma peau. Les produits Arvéa sont vraiment magiques !"
                    </p>
                    <h4 class="font-semibold text-gray-800">Emily R.</h4>
                    <p class="text-sm text-gray-500">Ingénieure Logiciel</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="card p-8 text-center">
                    <div class="flex justify-center mb-4">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 italic">
                        "La qualité des produits Arvéa est incomparable. Je les utilise exclusivement maintenant."
                    </p>
                    <h4 class="font-semibold text-gray-800">David K.</h4>
                    <p class="text-sm text-gray-500">Graphiste</p>
                </div>

                <!-- Testimonial 3 -->
                <div class="card p-8 text-center">
                    <div class="flex justify-center mb-4">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6 italic">
                        "J'adore le côté durable et écoresponsable d'Arvéa. Et leurs produits sont excellents !"
                    </p>
                    <h4 class="font-semibold text-gray-800">Sarah T.</h4>
                    <p class="text-sm text-gray-500">Responsable Marketing</p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.app>

<script>
function addToCart(productId) {
    fetch('{{ route("product.add-to-cart") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Afficher un message de succès
            showNotification(data.message, 'success');
            // Mettre à jour le compteur du panier
            updateCartCount(data.cart_count);
            // Déclencher l'événement cart-updated pour synchroniser avec Livewire
            document.dispatchEvent(new CustomEvent('cart-updated'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Erreur lors de l\'ajout au panier', 'error');
    });
}

function addToWishlist(productId) {
    fetch('{{ route("product.add-to-wishlist") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            updateWishlistCount(data.wishlist_count);
            // Déclencher l'événement wishlist-updated pour synchroniser avec Livewire
            document.dispatchEvent(new CustomEvent('wishlist-updated'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Erreur lors de l\'ajout aux favoris', 'error');
    });
}

function showNotification(message, type) {
    // Créer une notification temporaire
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg text-white ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Supprimer la notification après 3 secondes
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function updateCartCount(count) {
    // Mettre à jour le compteur du panier dans la navigation
    const cartCountElement = document.querySelector('.cart-count');
    if (cartCountElement) {
        cartCountElement.textContent = count;
    } else if (count > 0) {
        // Créer le compteur s'il n'existe pas
        const cartLink = document.querySelector('a[href*="cart"]');
        if (cartLink) {
            const newCountElement = document.createElement('span');
            newCountElement.className = 'cart-count absolute -top-2 -right-2 bg-green-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse';
            newCountElement.textContent = count;
            cartLink.appendChild(newCountElement);
        }
    }
}

function updateWishlistCount(count) {
    // Mettre à jour le compteur des favoris dans la navigation
    const wishlistCountElement = document.querySelector('.wishlist-count');
    if (wishlistCountElement) {
        wishlistCountElement.textContent = count;
        if (count === 0) {
            wishlistCountElement.remove();
        }
    } else if (count > 0) {
        // Créer le compteur s'il n'existe pas
        const wishlistLink = document.querySelector('a[href*="wishlist"]');
        if (wishlistLink) {
            const newCountElement = document.createElement('span');
            newCountElement.className = 'wishlist-count absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse';
            newCountElement.textContent = count;
            wishlistLink.appendChild(newCountElement);
        }
    }
}
</script>
