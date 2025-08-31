<div class="container-arvea py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="section-title">Mon Panier</h1>
        <p class="section-subtitle">
            Révisez vos articles et finalisez votre commande en toute simplicité.
        </p>
    </div>

    <!-- Error Message -->
    <div class="text-center py-16">
        <div class="w-32 h-32 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-8">
            <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Erreur lors du chargement du panier</h2>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
            Une erreur s'est produite lors du chargement de votre panier. Veuillez réessayer.
        </p>
        
        @if(isset($error))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-8 max-w-md mx-auto">
                <p class="text-red-800 text-sm">{{ $error }}</p>
            </div>
        @endif
        
        <div class="flex gap-4 justify-center">
            <a href="{{ route('shop.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag mr-2"></i>
                Retourner à la boutique
            </a>
            <button onclick="window.location.reload()" class="btn btn-secondary">
                <i class="fas fa-refresh mr-2"></i>
                Recharger
            </button>
        </div>
    </div>
</div>
