<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription - Arvéa</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f9f8f4] text-gray-800 min-h-screen flex items-center justify-center py-8">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('shop.index') }}" class="inline-block">
                <h1 class="text-3xl font-bold text-[#7a6b5f] tracking-wide">Arvéa</h1>
            </a>
            <p class="text-[#8b7d72] mt-2">Rejoignez la communauté Arvéa</p>
        </div>

        <!-- Register Form -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Créer un compte</h2>
                <p class="text-gray-600">Commencez votre voyage avec Arvéa</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p class="text-sm">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-6">
                @csrf
                
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            class="form-input pl-10"
                            placeholder="Votre nom complet"
                        />
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="form-input pl-10"
                            placeholder="votre@email.com"
                        />
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            class="form-input pl-10"
                            placeholder="Minimum 8 caractères"
                        />
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Le mot de passe doit contenir au moins 8 caractères
                    </p>
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            class="form-input pl-10"
                            placeholder="Confirmez votre mot de passe"
                        />
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start">
                    <input
                        type="checkbox"
                        name="terms"
                        required
                        class="mt-1 rounded border-gray-300 text-[#7a6b5f] focus:ring-[#7a6b5f]"
                    >
                    <label class="ml-2 text-sm text-gray-600">
                        J'accepte les 
                        <a href="#" class="text-[#7a6b5f] hover:text-[#493f35] underline">conditions d'utilisation</a>
                        et la 
                        <a href="#" class="text-[#7a6b5f] hover:text-[#493f35] underline">politique de confidentialité</a>
                    </label>
                </div>

                <!-- Newsletter -->
                <div class="flex items-start">
                    <input
                        type="checkbox"
                        name="newsletter"
                        class="mt-1 rounded border-gray-300 text-[#7a6b5f] focus:ring-[#7a6b5f]"
                    >
                    <label class="ml-2 text-sm text-gray-600">
                        Je souhaite recevoir la newsletter Arvéa avec les dernières nouveautés et offres spéciales
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary w-full">
                    <i class="fas fa-user-plus mr-2"></i>
                    Créer mon compte
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">ou</span>
                    </div>
                </div>
            </div>

            <!-- Login Link -->
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Déjà un compte ? 
                    <a href="{{ route('login') }}" class="font-medium text-[#7a6b5f] hover:text-[#493f35] transition-colors duration-200">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>

        <!-- Benefits -->
        <div class="mt-8 bg-[#f9f7f5] rounded-2xl p-6">
            <h3 class="font-semibold text-[#7a6b5f] mb-4 text-center">Pourquoi rejoindre Arvéa ?</h3>
            <div class="space-y-3">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-gift text-[#7a6b5f]"></i>
                    <span class="text-sm text-gray-700">Offres exclusives et réductions</span>
                </div>
                <div class="flex items-center space-x-3">
                    <i class="fas fa-shipping-fast text-[#7a6b5f]"></i>
                                            <span class="text-sm text-gray-700">Livraison gratuite dès 30.000 FCFA</span>
                </div>
                <div class="flex items-center space-x-3">
                    <i class="fas fa-heart text-[#7a6b5f]"></i>
                    <span class="text-sm text-gray-700">Produits naturels et éthiques</span>
                </div>
            </div>
        </div>

        <!-- Back to Shop -->
        <div class="text-center mt-6">
            <a href="{{ route('shop.index') }}" class="text-[#7a6b5f] hover:text-[#493f35] text-sm font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-1"></i>
                Retour à la boutique
            </a>
        </div>
    </div>
</body>
</html>
