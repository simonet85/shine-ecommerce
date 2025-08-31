<div class="container-arvea py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="section-title">Finaliser la Commande</h1>
        <p class="section-subtitle">
            Révisez votre commande et procédez au paiement en toute sécurité.
        </p>
    </div>

    @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Summary -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-[#7a6b5f]">
                            Résumé de votre commande
                        </h2>
                    </div>
                    
                    <div class="divide-y divide-gray-100">
                        @foreach($cartItems as $item)
                            <div class="p-6">
                                <div class="flex items-center space-x-4">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0">
                                        <img
                                            src="{{ $item['p']->image_path ? asset($item['p']->image_path) : 'https://via.placeholder.com/120x120?text=' . urlencode($item['p']->name) }}"
                                            alt="{{ $item['p']->name }}"
                                            class="w-20 h-20 object-cover rounded-lg"
                                        />
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-800 mb-1">
                                                    {{ $item['p']->name }}
                                                </h3>
                                                @if($item['p']->category)
                                                    <p class="text-sm text-[#8b7d72] mb-2">
                                                        {{ $item['p']->category->name }}
                                                    </p>
                                                @endif
                                                <p class="text-sm text-gray-600">
                                                    Quantité: {{ $item['qty'] }}
                                                </p>
                                            </div>
                                            
                                            <!-- Price -->
                                            <div class="text-right">
                                                <p class="text-lg font-bold text-[#7a6b5f]">
                                                    {{ formatPrice($item['total']) }}
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    {{ formatPrice($item['p']->price) }} l'unité
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- User Information -->
                <div class="mt-8 bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-[#7a6b5f]">
                            Informations de livraison
                        </h2>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Prénom
                                </label>
                                <input type="text" value="{{ auth()->user()->name }}" class="form-input" readonly>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Email
                                </label>
                                <input type="email" value="{{ auth()->user()->email }}" class="form-input" readonly>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Adresse de livraison
                                </label>
                                <textarea class="form-input" rows="3" placeholder="Votre adresse complète"></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Téléphone
                                </label>
                                <input type="tel" class="form-input" placeholder="Votre numéro de téléphone">
                            </div>
                            

                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="mt-8 bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-[#7a6b5f]">
                            Méthode de paiement
                        </h2>
                    </div>
                    
                    <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center p-4 border rounded-lg hover:bg-gray-50 cursor-pointer {{ $paymentMethod === 'card' ? 'border-[#7a6b5f] bg-[#f9f7f5]' : 'border-gray-200' }}" wire:click="$set('paymentMethod', 'card')">
                            <input type="radio" wire:model.live="paymentMethod" name="payment_method" value="card" class="mr-3 text-[#7a6b5f]" {{ $paymentMethod === 'card' ? 'checked' : '' }}>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-credit-card text-[#7a6b5f] text-lg"></i>
                                <div>
                                    <p class="font-medium text-gray-800">Carte bancaire</p>
                                    <p class="text-sm text-gray-600">Visa, Mastercard, American Express</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-4 border rounded-lg hover:bg-gray-50 cursor-pointer {{ $paymentMethod === 'paypal' ? 'border-[#7a6b5f] bg-[#f9f7f5]' : 'border-gray-200' }}" wire:click="$set('paymentMethod', 'paypal')">
                            <input type="radio" wire:model.live="paymentMethod" name="payment_method" value="paypal" class="mr-3 text-[#7a6b5f]" {{ $paymentMethod === 'paypal' ? 'checked' : '' }}>
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-paypal text-[#7a6b5f] text-lg"></i>
                                <div>
                                    <p class="font-medium text-gray-800">PayPal</p>
                                    <p class="text-sm text-gray-600">Paiement sécurisé via PayPal</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-4 border rounded-lg hover:bg-gray-50 cursor-pointer {{ $paymentMethod === 'cash' ? 'border-[#7a6b5f] bg-[#f9f7f5]' : 'border-gray-200' }}" wire:click="$set('paymentMethod', 'cash')">
                            <input type="radio" wire:model.live="paymentMethod" name="payment_method" value="cash" class="mr-3 text-[#7a6b5f]" {{ $paymentMethod === 'cash' ? 'checked' : '' }}>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-money-bill-wave text-[#7a6b5f] text-lg"></i>
                                <div>
                                    <p class="font-medium text-gray-800">Cash à la livraison</p>
                                    <p class="text-sm text-gray-600">Paiement en espèces à la réception</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden sticky top-24">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-xl font-semibold text-[#7a6b5f]">
                            Résumé de la commande
                        </h2>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        <!-- Order Items -->
                        <div class="space-y-3">
                            @foreach($cartItems as $item)
                                <div class="flex justify-between items-center text-sm">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-800">{{ $item['p']->name }}</p>
                                        <p class="text-gray-600">Qty: {{ $item['qty'] }}</p>
                                    </div>
                                    <span class="font-semibold text-gray-800">{{ formatPrice($item['total']) }}</span>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="border-t border-gray-200 pt-4 space-y-3">
                            <!-- Subtotal -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Sous-total</span>
                                <span class="font-semibold text-gray-800">{{ formatPrice($total) }}</span>
                            </div>
                            
                            <!-- Shipping -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Livraison</span>
                                <span class="font-semibold text-green-600">Gratuite</span>
                            </div>
                            
                            <!-- Tax -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">TVA (20%)</span>
                                <span class="font-semibold text-gray-800">{{ formatPrice($total * 0.2) }}</span>
                            </div>
                            
                            <!-- Total -->
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold text-[#7a6b5f]">Total</span>
                                    <span class="text-2xl font-bold text-[#7a6b5f]">{{ formatPrice($total * 1.2) }}</span>
                                </div>
                            </div>
                        </div>
                        

                        
                        <!-- Place Order Button -->
                        <div class="pt-4">
                            <button wire:click="placeOrder" wire:loading.attr="disabled" wire:loading.class="opacity-50" class="btn btn-primary w-full text-center">
                                <span wire:loading.remove>
                                    <i class="fas fa-lock mr-2"></i>
                                    Confirmer la commande
                                </span>
                                <span wire:loading>
                                    <i class="fas fa-spinner fa-spin mr-2"></i>
                                    Traitement en cours...
                                </span>
                            </button>
                        </div>
                        
                        <!-- Security Notice -->
                        <div class="text-center text-xs text-gray-500">
                            <i class="fas fa-shield-alt mr-1"></i>
                            Paiement sécurisé SSL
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
                
                <!-- Return Policy -->
                <div class="mt-6 bg-[#f9f7f5] rounded-2xl p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-undo text-[#7a6b5f] text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Retours gratuits</h3>
                            <p class="text-sm text-gray-600">
                                Retours acceptés sous 30 jours. Livraison gratuite pour toute commande.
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
                Ajoutez des produits à votre panier avant de procéder au checkout.
            </p>
            
            <a href="{{ route('shop.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag mr-2"></i>
                Continuer les achats
            </a>
        </div>
    @endif


</div>
