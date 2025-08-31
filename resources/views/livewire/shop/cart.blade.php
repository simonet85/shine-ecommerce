<div class="container-arvea py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="section-title">Mon Panier</h1>
        <p class="section-subtitle">
            Révisez vos articles et finalisez votre commande en toute simplicité.
        </p>
    </div>

    @if($this->lines->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-[#7a6b5f]">
                            Articles ({{ $this->lines->count() }})
                        </h2>
                    </div>
                    
                    <div class="divide-y divide-gray-100">
                        @foreach($this->lines as $line)
                            <div class="p-6">
                                <div class="flex items-center space-x-4">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0">
                                        <img
                                            src="{{ $line['p']->image_path ? asset($line['p']->image_path) : 'https://via.placeholder.com/120x120?text=' . urlencode($line['p']->name) }}"
                                            alt="{{ $line['p']->name }}"
                                            class="w-20 h-20 object-cover rounded-lg"
                                        />
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-800 mb-1">
                                                    {{ $line['p']->name }}
                                                </h3>
                                                @if($line['p']->category)
                                                    <p class="text-sm text-[#8b7d72] mb-2">
                                                        {{ $line['p']->category->name }}
                                                    </p>
                                                @endif
                                                <p class="text-sm text-gray-600 line-clamp-2">
                                                    {{ Str::limit($line['p']->description, 80) }}
                                                </p>
                                            </div>
                                            
                                            <!-- Price -->
                                            <div class="text-right ml-4">
                                                <p class="text-lg font-bold text-[#7a6b5f]">
                                                    {{ formatPrice($line['p']->price) }}
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    l'unité
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Quantity Controls -->
                                        <div class="flex items-center justify-between mt-4">
                                            <div class="flex items-center">
                                                <!-- Quantity Selector -->
                                                <div class="flex items-center bg-[#f9f7f5] rounded-xl border border-[#e7e5e0] overflow-hidden">
                                                    <!-- Decrease Button -->
                                                    <button
                                                        wire:click="updateQuantity({{ $line['p']->id }}, {{ $line['qty'] - 1 }})"
                                                        {{ $line['qty'] <= 1 ? 'disabled' : '' }}
                                                        class="w-10 h-10 flex items-center justify-center bg-white hover:bg-[#f9f7f5] transition-all duration-200 {{ $line['qty'] <= 1 ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105' }}"
                                                    >
                                                        <i class="fas fa-minus text-sm text-[#7a6b5f]"></i>
                                                    </button>
                                                    
                                                    <!-- Quantity Display -->
                                                    <div class="px-4 py-2 bg-[#f9f7f5] border-x border-[#e7e5e0]">
                                                        <span class="text-lg font-semibold text-[#7a6b5f] min-w-[2rem] text-center block">
                                                            {{ $line['qty'] }}
                                                        </span>
                                                    </div>
                                                    
                                                    <!-- Increase Button -->
                                                    <button
                                                        wire:click="updateQuantity({{ $line['p']->id }}, {{ $line['qty'] + 1 }})"
                                                        {{ $line['p']->stock <= $line['qty'] ? 'disabled' : '' }}
                                                        class="w-10 h-10 flex items-center justify-center bg-white hover:bg-[#f9f7f5] transition-all duration-200 {{ $line['p']->stock <= $line['qty'] ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105' }}"
                                                    >
                                                        <i class="fas fa-plus text-sm text-[#7a6b5f]"></i>
                                                    </button>
                                                </div>
                                                
                                                <!-- Stock Warning -->
                                                @if($line['p']->stock <= $line['qty'])
                                                    <div class="ml-3 flex items-center">
                                                        <i class="fas fa-exclamation-triangle text-orange-500 text-xs mr-1"></i>
                                                        <span class="text-xs text-orange-600 font-medium">
                                                            Stock limité ({{ $line['p']->stock }})
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Line Total -->
                                            <div class="text-right">
                                                <p class="text-xl font-bold text-[#7a6b5f]">
                                                    {{ formatPrice($line['total']) }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Remove Button -->
                                        <div class="flex justify-end mt-4">
                                            <button
                                                wire:click="remove({{ $line['p']->id }})"
                                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 hover:border-red-300 transition-all duration-200 group"
                                            >
                                                <i class="fas fa-trash text-xs mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                                                <span>Supprimer</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden sticky top-24">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-[#7a6b5f]">
                            Résumé de la commande
                        </h2>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        <!-- Subtotal -->
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Sous-total</span>
                            <span class="font-semibold text-gray-800">{{ formatPrice($this->total) }}</span>
                        </div>
                        
                        <!-- Shipping -->
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Livraison</span>
                            <span class="font-semibold text-green-600">Gratuite</span>
                        </div>
                        
                        <!-- Tax -->
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">TVA (20%)</span>
                            <span class="font-semibold text-gray-800">{{ formatPrice($this->total * 0.2) }}</span>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-[#7a6b5f]">Total</span>
                                <span class="text-2xl font-bold text-[#7a6b5f]">{{ formatPrice($this->total * 1.2) }}</span>
                            </div>
                        </div>
                        
                        <!-- Checkout Button -->
                        <div class="pt-4">
                            <a href="{{ route('shop.checkout') }}" class="btn btn-primary w-full text-center">
                                <i class="fas fa-lock mr-2"></i>
                                Procéder au paiement
                            </a>
                        </div>
                        
                        <!-- Continue Shopping -->
                        <div class="text-center space-y-2">
                            <a href="{{ route('shop.index') }}" class="text-[#7a6b5f] hover:text-[#493f35] text-sm font-medium transition-colors duration-200">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Continuer les achats
                            </a>
                            
                            <button
                                wire:click="clearCart"
                                class="text-red-600 hover:text-red-700 text-sm font-medium transition-colors duration-200"
                                onclick="return confirm('Êtes-vous sûr de vouloir vider votre panier ?')"
                            >
                                <i class="fas fa-trash mr-1"></i>
                                Vider le panier
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Security Info -->
                <div class="mt-6 bg-[#f9f7f5] rounded-2xl p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-shield-alt text-[#7a6b5f] text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Paiement sécurisé</h3>
                            <p class="text-sm text-gray-600">
                                Vos informations de paiement sont protégées par un cryptage SSL de niveau bancaire.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="text-center py-16">
            <div class="w-32 h-32 bg-[#f9f7f5] rounded-full flex items-center justify-center mx-auto mb-8">
                <i class="fas fa-shopping-cart text-4xl text-[#7a6b5f]"></i>
            </div>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Votre panier est vide</h2>
            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                Découvrez notre collection de produits premium et commencez votre shopping dès maintenant.
            </p>
            
            <a href="{{ route('shop.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag mr-2"></i>
                Découvrir nos produits
            </a>
        </div>
        
        <!-- Featured Products -->
        <div class="mt-16">
            <div class="text-center mb-8">
                <h3 class="text-xl font-semibold text-[#7a6b5f] mb-2">Produits populaires</h3>
                <p class="text-gray-600">Vous pourriez aimer ces produits</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($suggestedProducts as $product)
                    <div class="product-card group">
                        <div class="relative overflow-hidden">
                            <img
                                src="{{ $product->image_path ? asset($product->image_path) : 'https://via.placeholder.com/300x200?text=' . urlencode($product->name) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105"
                            />
                        </div>
                        <div class="p-4">
                            <h4 class="font-semibold text-gray-800 mb-2">{{ $product->name }}</h4>
                            <p class="text-lg font-bold text-[#7a6b5f] mb-3">{{ formatPrice($product->price) }}</p>
                            <button wire:click="add({{ $product->id }})" class="btn btn-primary w-full">
                                <i class="fas fa-plus mr-2"></i>
                                Ajouter
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
