<div class="bg-white min-h-screen">
    <!-- Header Section -->
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-bold text-[#7a6b5f] text-center mb-4">Mes Favoris</h1>
            <p class="text-gray-600 text-center max-w-2xl mx-auto">
                Retrouvez tous vos produits favoris et gérez votre liste de souhaits.
            </p>
        </div>
    </div>

    <div class="container-arvea py-8">
        @if($this->wishlistProducts->count() > 0)
            <!-- Wishlist Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
                <div class="mb-4 sm:mb-0">
                    <h2 class="text-2xl font-bold text-[#7a6b5f]">
                        {{ $this->wishlistProducts->count() }} produit{{ $this->wishlistProducts->count() > 1 ? 's' : '' }} favori{{ $this->wishlistProducts->count() > 1 ? 's' : '' }}
                    </h2>
                </div>
                <div class="flex gap-3">
                    <button onclick="addAllToCart()" class="bg-[#7a6b5f] text-white px-6 py-2 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 text-sm font-medium">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Tout ajouter au panier
                    </button>
                    <button wire:click="clearWishlist" class="border border-red-500 text-red-500 px-6 py-2 rounded-lg hover:bg-red-500 hover:text-white transition-colors duration-200 text-sm font-medium">
                        <i class="fas fa-trash mr-2"></i>
                        Vider la liste
                    </button>
                </div>
            </div>

            <!-- Wishlist Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($this->wishlistProducts as $product)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                        <div class="relative">
                            <img src="{{ $product->image_path ? asset($product->image_path) : 'https://via.placeholder.com/300x300?text=' . urlencode($product->name) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-64 object-cover">
                            
                            <!-- Remove from Wishlist Button -->
                            <button wire:click="removeFromWishlist({{ $product->id }})" 
                                    class="absolute top-2 right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors duration-200">
                                <i class="fas fa-times text-sm"></i>
                            </button>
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
                                <button onclick="addToCart({{ $product->id }})" class="flex-1 bg-[#7a6b5f] text-white py-2 px-4 rounded text-sm font-medium hover:bg-[#6a5b4f] transition-colors duration-200">
                                    <i class="fas fa-shopping-cart mr-1"></i>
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

            <!-- Empty State (hidden when products exist) -->
        @else
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-[#f9f7f5] rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart text-3xl text-[#7a6b5f]"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Votre liste de favoris est vide</h3>
                <p class="text-gray-600 mb-6">Découvrez nos produits et ajoutez-les à vos favoris pour les retrouver facilement.</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-[#7a6b5f] text-white px-6 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 font-medium">
                    <i class="fas fa-shopping-bag mr-2"></i>
                    Découvrir nos produits
                </a>
            </div>
        @endif
    </div>
</div>

<!-- JavaScript pour les actions -->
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
                showNotification(data.message, 'success');
                updateCartCount(data.cart_count);
            } else {
                showNotification('Erreur lors de l\'ajout au panier', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors de l\'ajout au panier', 'error');
        });
    }

    function addAllToCart() {
        const productIds = @json($this->wishlistProducts->pluck('id'));
        
        if (productIds.length === 0) {
            showNotification('Aucun produit à ajouter', 'error');
            return;
        }

        // Ajouter tous les produits un par un
        let addedCount = 0;
        const totalProducts = productIds.length;

        productIds.forEach((productId, index) => {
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
                    addedCount++;
                    updateCartCount(data.cart_count);
                    
                    if (addedCount === totalProducts) {
                        showNotification(`${addedCount} produit${addedCount > 1 ? 's' : ''} ajouté${addedCount > 1 ? 's' : ''} au panier !`, 'success');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    }

    function showNotification(message, type) {
        // Créer la notification
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Animer l'entrée
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        // Supprimer après 3 secondes
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    function updateCartCount(count) {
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

    // Écouter les événements Livewire
    document.addEventListener('livewire:init', () => {
        Livewire.on('wishlist-updated', () => {
            // Recharger la page pour mettre à jour l'affichage
            window.location.reload();
        });
    });
</script>
