<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
                <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Arvéa') }} - E-commerce</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
        


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-[#f9f8f4] text-gray-800 overflow-x-hidden">
        <!-- Navigation -->
        <nav class="bg-[#f9f7f5] sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
                <div class="flex flex-col text-center">
                    <a href="{{ route('home') }}" class="group">
                        <h1 class="text-2xl font-bold text-[#7a6b5f] tracking-wide group-hover:text-[#493f35] transition-colors duration-200">{{ getSetting('site_title', 'Arvéa') }}</h1>
                        @if(getSetting('site_subtitle'))
                            <p class="text-sm text-gray-600 mt-1 group-hover:text-gray-700 transition-colors duration-200">{{ getSetting('site_subtitle') }}</p>
                        @endif
                    </a>
                </div>

                <!-- Menu desktop -->
                <div class="hidden md:flex gap-8 text-sm uppercase font-medium tracking-wide">
                    <a href="{{ route('home') }}" class="hover:text-[#7a6b5f] transition-colors duration-200">Accueil</a>
                    <a href="{{ route('shop.index') }}" class="hover:text-[#7a6b5f] transition-colors duration-200">Produits</a>
                    <a href="{{ route('about') }}" class="hover:text-[#7a6b5f] transition-colors duration-200">À propos</a>
                    <a href="{{ route('categories') }}" class="hover:text-[#7a6b5f] transition-colors duration-200">Catégories</a>
                    <!-- Contact -->
                    <a href="{{ route('shop.contact') }}" class="hover:text-[#7a6b5f] transition-colors duration-200">
                        Contact
                    </a>
                </div>

                <!-- Right icons -->
                <div class="flex items-center gap-4 text-xl text-[#7a6b5f] relative">
                    <!-- Search -->
                    <div class="relative">
                        <button id="search-toggle" class="hover:text-black transition-colors duration-200">
                            <i class="fas fa-search"></i>
                        </button>
                        <!-- Search Modal -->
                        <div id="search-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
                            <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800">Rechercher</h3>
                                    <button id="search-close" class="text-gray-500 hover:text-gray-700">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <form action="{{ route('shop.index') }}" method="GET" class="space-y-4">
                                    <div>
                                        <input 
                                            type="text" 
                                            name="search" 
                                            placeholder="Rechercher un produit..." 
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f]"
                                            value="{{ request('search') }}"
                                        >
                                    </div>
                                    <div class="flex gap-2">
                                        <button type="submit" class="flex-1 bg-[#7a6b5f] text-white py-2 px-4 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                                            Rechercher
                                        </button>
                                        <button type="button" id="search-cancel" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                            Annuler
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Wishlist -->
                    <a href="{{ route('shop.wishlist') }}" class="relative hover:text-black transition-colors duration-200">
                        <i class="fas fa-heart"></i>
                        @php
                            $wishlistCount = session('wishlist') ? count(session('wishlist')) : 0;
                        @endphp
                        @if($wishlistCount > 0)
                            <span class="wishlist-count absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>


                    <!-- User Account -->
                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-2 hover:text-black transition-colors duration-200">
                                <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-gray-200">
                                    <img src="{{ auth()->user()->profile_image_url }}"
                                         alt="Photo de profil"
                                         class="w-full h-full object-cover">
                                </div>
                                <span class="text-sm text-gray-700 hidden md:block">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                                   <a href="{{ route('notifications.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                       <i class="fas fa-bell mr-3 text-[#7a6b5f]"></i>
                       Mes Notifications
                       @php
                           $notificationCount = \App\Models\Notification::where('active', true)
                               ->where(function($query) {
                                   $query->where('target_audience', 'all');
                                   if (auth()->user()->hasRole('admin')) {
                                       $query->orWhere('target_audience', 'admins');
                                   }
                                   if (auth()->user()->hasRole('customer')) {
                                       $query->orWhere('target_audience', 'customers');
                                   }
                               })
                               ->whereDoesntHave('users', function($query) {
                                   $query->where('user_id', auth()->id())
                                         ->whereNotNull('read_at');
                               })
                               ->count();
                       @endphp
                                    @if($notificationCount > 0)
                                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ $notificationCount }}
                                        </span>
                                    @endif
                                </a>
                                
                                <a href="{{ route('admin.invoices.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                    <i class="fas fa-file-invoice mr-3 text-[#7a6b5f]"></i>
                                    Mes Factures
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                        <i class="fas fa-sign-out-alt mr-3 text-red-500"></i>
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-black transition-colors duration-200">
                            <i class="fas fa-user"></i>
                        </a>
                    @endauth

                    <!-- Cart -->
                    <a href="{{ route('shop.cart') }}" class="relative hover:text-black transition-colors duration-200">
                        <i class="fas fa-shopping-cart"></i>
                        @php
                            $cartCount = session('cart') ? count(session('cart')) : 0;
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-count absolute -top-2 -right-2 bg-green-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Mobile menu toggle -->
                    <button id="mobile-menu-button" class="md:hidden ml-2">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu-content" class="hidden md:hidden bg-[#f5f4f2] px-6 py-4">
                <div class="flex flex-col gap-2 text-sm">
                    <a href="{{ route('home') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">Accueil</a>
                    <a href="{{ route('shop.index') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">Produits</a>
                    <a href="{{ route('about') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">À propos</a>
                    <a href="{{ route('categories') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">Catégories</a>
                    <a href="{{ route('shop.contact') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">Contact</a>
                    @auth
                                   <a href="{{ route('notifications.index') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200 flex items-center justify-between">
               <span>Mes Notifications</span>
               @php
                   $notificationCount = \App\Models\Notification::where('active', true)
                       ->where(function($query) {
                           $query->where('target_audience', 'all');
                           if (auth()->user()->hasRole('admin')) {
                               $query->orWhere('target_audience', 'admins');
                           }
                           if (auth()->user()->hasRole('customer')) {
                               $query->orWhere('target_audience', 'customers');
                           }
                       })
                       ->whereDoesntHave('users', function($query) {
                           $query->where('user_id', auth()->id())
                                 ->whereNotNull('read_at');
                       })
                       ->count();
               @endphp
                            @if($notificationCount > 0)
                                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                    {{ $notificationCount }}
                                </span>
                            @endif
                        </a>
                        
                        <a href="{{ route('admin.invoices.index') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">
                            Mes Factures
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left py-1 hover:text-[#7a6b5f] transition-colors duration-200">
                                Déconnexion
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">Connexion</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="py-1 hover:text-[#7a6b5f] transition-colors duration-200">Inscription</a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Contenu principal -->
        <main class="min-h-screen">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-[#f9f5f2] text-neutral-800 py-16">
            <div class="container mx-auto px-4">
                <!-- Newsletter Section -->
                <div class="text-center mb-12">
                    <h2 class="font-serif text-medium md:text-5xl font-medium text-[#7a6b5f] mb-6">
                        Rejoignez Notre Newsletter
                    </h2>
                    <p class="text-[#8b7d72] mb-6">
                        Abonnez-vous pour recevoir des mises à jour sur nos nouveaux produits, offres spéciales et conseils beauté.
                    </p>
                    <form class="flex justify-center items-center max-w-md mx-auto">
                        <input
                            type="email"
                            placeholder="Votre adresse email"
                            class="w-full px-4 py-2 border border-neutral-300 rounded-l-md focus:outline-none focus:ring focus:ring-[#7a6b5f]"
                        />
                        <button
                            type="submit"
                            class="bg-[#493f35] text-white px-6 py-2 rounded-r-md hover:bg-[#655b51] transition-colors duration-200"
                        >
                            S'abonner
                        </button>
                    </form>
                    <p class="text-xs text-[#8b7d72] mt-3">
                        En vous abonnant, vous acceptez notre politique de confidentialité.
                    </p>
                </div>

                <!-- Footer Links -->
                <div class="bg-[#f9f7f5] px-6 md:px-12 lg:px-24 py-12 mt-16">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 border-t border-neutral-300 pt-12 text-center md:text-left justify-items-center md:items-start">
                        <!-- About Section -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4 text-[#8b7d72]">ARVÉA</h3>
                            <p class="text-neutral-600 mb-4 max-w-sm">
                                Arvéa Nature crée des cosmétiques premium qui s'harmonisent avec votre beauté naturelle, 
                                améliorant ce qui vous rend unique.
                            </p>
                            <div class="flex space-x-4 justify-center md:justify-start">
                                <a href="#" class="text-neutral-600 hover:text-neutral-800 transition transform hover:scale-110 duration-200 text-xl">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="#" class="text-neutral-600 hover:text-neutral-800 transition transform hover:scale-110 duration-200 text-xl">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="text-neutral-600 hover:text-neutral-800 transition transform hover:scale-110 duration-200 text-xl">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </div>
                        </div>

                                                 <!-- Quick Links Section -->
                         <div>
                             <h3 class="text-lg font-semibold mb-4 text-neutral-800">Liens Rapides</h3>
                                                           <ul class="space-y-2 text-neutral-600">
                                  <li><a href="{{ route('shop.index') }}" class="hover:text-neutral-800 transition-colors duration-200">Tous les Produits</a></li>
                                  <li><a href="{{ route('categories') }}" class="hover:text-neutral-800 transition-colors duration-200">Catégories</a></li>
                                  <li><a href="{{ route('about') }}" class="hover:text-neutral-800 transition-colors duration-200">À Propos</a></li>
                                  <li><a href="{{ route('shop.contact') }}" class="hover:text-neutral-800 transition-colors duration-200">Contact</a></li>
                                  <li><a href="{{ route('shipping-returns') }}" class="hover:text-neutral-800 transition-colors duration-200">Livraison & Retours</a></li>
                              </ul>
                         </div>

                                                 <!-- Information Section -->
                         <div>
                             <h3 class="text-lg font-semibold mb-4 text-neutral-800">Information</h3>
                                                           <ul class="space-y-2 text-neutral-600">
                                  <li><a href="{{ route('about') }}" class="hover:text-neutral-800 transition-colors duration-200">À Propos</a></li>
                                  <li><a href="{{ route('shop.contact') }}" class="hover:text-neutral-800 transition-colors duration-200">Contact</a></li>
                                  <li><a href="{{ route('shipping-returns') }}" class="hover:text-neutral-800 transition-colors duration-200">Livraison & Retours</a></li>
                                  <li><a href="{{ route('privacy-policy') }}" class="hover:text-neutral-800 transition-colors duration-200">Politique de Confidentialité</a></li>
                                  <li><a href="{{ route('terms-conditions') }}" class="hover:text-neutral-800 transition-colors duration-200">Conditions Générales</a></li>
                              </ul>
                         </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="mt-8 text-center text-sm text-neutral-500 border-t border-neutral-300 pt-6">
                    <p>© {{ date('Y') }} Arvéa Nature. Tous droits réservés.</p>
                    <p>contact@arvea-nature.com | +1 (555) 123-4567 | 123 Beauty Lane, Cosmetics City, CO 12345</p>
                </div>
            </div>
        </footer>

        @livewireScripts
        
        <!-- JavaScript for Mobile Menu and Search -->
        <script>
            // Mobile Menu
            const btn = document.getElementById("mobile-menu-button");
            const menu = document.getElementById("mobile-menu-content");

            if (btn && menu) {
                btn.addEventListener("click", () => {
                    menu.classList.toggle("hidden");
                });
            }

            // Search Modal
            const searchToggle = document.getElementById("search-toggle");
            const searchModal = document.getElementById("search-modal");
            const searchClose = document.getElementById("search-close");
            const searchCancel = document.getElementById("search-cancel");

            if (searchToggle && searchModal) {
                searchToggle.addEventListener("click", () => {
                    searchModal.classList.remove("hidden");
                    document.body.style.overflow = "hidden";
                });
            }

            if (searchClose && searchModal) {
                searchClose.addEventListener("click", () => {
                    searchModal.classList.add("hidden");
                    document.body.style.overflow = "auto";
                });
            }

            if (searchCancel && searchModal) {
                searchCancel.addEventListener("click", () => {
                    searchModal.classList.add("hidden");
                    document.body.style.overflow = "auto";
                });
            }

            // Close modal when clicking outside
            if (searchModal) {
                searchModal.addEventListener("click", (e) => {
                    if (e.target === searchModal) {
                        searchModal.classList.add("hidden");
                        document.body.style.overflow = "auto";
                    }
                });
            }

            // Close modal with Escape key
            document.addEventListener("keydown", (e) => {
                if (e.key === "Escape" && searchModal && !searchModal.classList.contains("hidden")) {
                    searchModal.classList.add("hidden");
                    document.body.style.overflow = "auto";
                }
            });

            // Cart counter update
            function updateCartCount() {
                fetch('{{ route("cart.count") }}', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    const cartCountElement = document.querySelector('.cart-count');
                    if (data.count > 0) {
                        if (cartCountElement) {
                            cartCountElement.textContent = data.count;
                        } else {
                            // Create cart count element if it doesn't exist
                            const cartLink = document.querySelector('a[href*="cart"]');
                            if (cartLink) {
                                const newCartCount = document.createElement('span');
                                newCartCount.className = 'cart-count absolute -top-2 -right-2 bg-green-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse';
                                newCartCount.textContent = data.count;
                                cartLink.appendChild(newCartCount);
                            }
                        }
                    } else {
                        // Remove cart count element if count is 0
                        if (cartCountElement) {
                            cartCountElement.remove();
                        }
                    }
                })
                .catch(error => console.error('Error updating cart count:', error));
            }

            // Wishlist counter update
            function updateWishlistCount() {
                fetch('{{ route("wishlist.count") }}', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    const wishlistCountElement = document.querySelector('.wishlist-count');
                    if (data.count > 0) {
                        if (wishlistCountElement) {
                            wishlistCountElement.textContent = data.count;
                        } else {
                            // Create wishlist count element if it doesn't exist
                            const wishlistLink = document.querySelector('a[href*="wishlist"]');
                            if (wishlistLink) {
                                const newWishlistCount = document.createElement('span');
                                newWishlistCount.className = 'wishlist-count absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse';
                                newWishlistCount.textContent = data.count;
                                wishlistLink.appendChild(newWishlistCount);
                            }
                        }
                    } else {
                        // Remove wishlist count element if count is 0
                        if (wishlistCountElement) {
                            wishlistCountElement.remove();
                        }
                    }
                })
                .catch(error => console.error('Error updating wishlist count:', error));
            }

            // Listen for Livewire events
            document.addEventListener('livewire:init', () => {
                // Cart events
                Livewire.on('cart-updated', () => {
                    updateCartCount();
                });
                
                Livewire.on('cart-count-updated', (count) => {
                    const cartCountElement = document.querySelector('.cart-count');
                    if (count > 0) {
                        if (cartCountElement) {
                            cartCountElement.textContent = count;
                        } else {
                            // Create cart count element if it doesn't exist
                            const cartLink = document.querySelector('a[href*="cart"]');
                            if (cartLink) {
                                const newCartCount = document.createElement('span');
                                newCartCount.className = 'cart-count absolute -top-2 -right-2 bg-green-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse';
                                newCartCount.textContent = count;
                                cartLink.appendChild(newCartCount);
                            }
                        }
                    } else {
                        // Remove cart count element if count is 0
                        if (cartCountElement) {
                            cartCountElement.remove();
                        }
                    }
                });

                // Wishlist events
                Livewire.on('wishlist-updated', () => {
                    updateWishlistCount();
                });
                
                Livewire.on('wishlist-count-updated', (count) => {
                    const wishlistCountElement = document.querySelector('.wishlist-count');
                    if (count > 0) {
                        if (wishlistCountElement) {
                            wishlistCountElement.textContent = count;
                        } else {
                            // Create wishlist count element if it doesn't exist
                            const wishlistLink = document.querySelector('a[href*="wishlist"]');
                            if (wishlistLink) {
                                const newWishlistCount = document.createElement('span');
                                newWishlistCount.className = 'wishlist-count absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse';
                                newWishlistCount.textContent = count;
                                wishlistLink.appendChild(newWishlistCount);
                            }
                        }
                    } else {
                        // Remove wishlist count element if count is 0
                        if (wishlistCountElement) {
                            wishlistCountElement.remove();
                        }
                    }
                });
            });

            // Also listen for custom events
            document.addEventListener('cart-updated', () => {
                updateCartCount();
            });

            document.addEventListener('wishlist-updated', () => {
                updateWishlistCount();
            });
            
            // Listen for SweetAlert2 events from Livewire
            document.addEventListener('livewire:init', () => {
                Livewire.on('show-toastr', (event) => {
                    console.log('Événement show-toastr reçu:', event);
                    
                    let data = event;
                    if (Array.isArray(event) && event.length > 0) {
                        data = event[0];
                    }
                    
                    const type = data.type;
                    const message = data.message;
                    
                    if (type && message) {
                        console.log('Affichage notification:', { type, message });
                        showNotification(message, type);
                    }
                });
                
                // Listen for redirect events from Livewire
                Livewire.on('redirect-to', (event) => {
                    console.log('Événement redirect-to reçu:', event);
                    
                    let data = event;
                    if (Array.isArray(event) && event.length > 0) {
                        data = event[0];
                    }
                    
                    const url = data.url || data;
                    
                    if (url && typeof url === 'string') {
                        console.log('Redirection vers:', url);
                        setTimeout(() => {
                            window.location.href = url;
                        }, 2000);
                    } else {
                        console.error('URL de redirection invalide:', url);
                    }
                });
            });
        </script>
        
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
        <!-- SweetAlert2 Configuration -->
        <script>
            // Configuration SweetAlert2
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
            
            // Fonction de notification pour le checkout
            window.showNotification = function(message, type = 'success') {
                if (typeof Swal !== 'undefined') {
                    Toast.fire({
                        icon: type,
                        title: message
                    });
                } else {
                    alert(message);
                }
            };
            
            // Afficher les messages flash avec SweetAlert2
            @if(session('success'))
                showNotification("{{ session('success') }}", 'success');
            @endif
            
            @if(session('error'))
                showNotification("{{ session('error') }}", 'error');
            @endif
            
            @if(session('warning'))
                showNotification("{{ session('warning') }}", 'warning');
            @endif
            
            @if(session('info'))
                showNotification("{{ session('info') }}", 'info');
            @endif
        </script>
    </body>
</html>
