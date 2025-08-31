<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Arvéa') }} - Administration</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-[#7a6b5f] text-white transition-all duration-300 ease-in-out flex-shrink-0 lg:relative fixed left-0 top-0 h-screen z-50" style="width: 256px;">
            <div class="p-6">
                                 <!-- Logo and Toggle -->
                 <div class="flex items-center justify-between mb-8">
                     <h1 class="text-2xl font-bold sidebar-text">Arvéa Admin</h1>
                     <button id="toggle-sidebar" class="hidden lg:block text-white hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-full p-2 transition-all duration-200" title="Réduire/Étendre le menu">
                         <i class="fas fa-bars text-xl"></i>
                     </button>
                 </div>

                <!-- Navigation -->
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                        <span class="sidebar-text">Tableau de bord</span>
                    </a>

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-box w-5 mr-3"></i>
                        <span class="sidebar-text">Produits</span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-tags w-5 mr-3"></i>
                        <span class="sidebar-text">Catégories</span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.ingredients.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.ingredients.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-leaf w-5 mr-3"></i>
                        <span class="sidebar-text">Ingrédients</span>
                    </a>
                    @endif

                    @if(hasPermission('view-orders') || hasPermission('view-own-orders'))
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-shopping-cart w-5 mr-3"></i>
                        <span class="sidebar-text">Commandes</span>
                    </a>
                    @endif

                    <!-- Notifications pour tous les utilisateurs -->
                    <a href="{{ route('notifications.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('notifications.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-bell w-5 mr-3"></i>
                        <span class="sidebar-text">Mes Notifications</span>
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

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.notifications.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.notifications.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-bell w-5 mr-3"></i>
                        <span class="sidebar-text">Gérer les Notifications</span>
                    </a>
                    @endif

                    <!-- Reçus -->
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('customer'))
                    <a href="{{ route('admin.invoices.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.invoices.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-receipt w-5 mr-3"></i>
                        <span class="sidebar-text">
                            @if(auth()->user()->hasRole('admin'))
                                Reçus
                            @else
                                Mes Reçus
                            @endif
                        </span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.couriers.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.couriers.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-truck w-5 mr-3"></i>
                        <span class="sidebar-text">Coursiers</span>
                    </a>
                    @endif

                    @if(hasPermission('view-messages'))
                    <a href="{{ route('admin.messages.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.messages.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-envelope w-5 mr-3"></i>
                        <span class="sidebar-text">Messages</span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-users w-5 mr-3"></i>
                        <span class="sidebar-text">Utilisateurs</span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.roles.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.roles.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-user-shield w-5 mr-3"></i>
                        <span class="sidebar-text">Rôles & Permissions</span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-cog w-5 mr-3"></i>
                        <span class="sidebar-text">Paramètres</span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.pages.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.pages.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-file-alt w-5 mr-3"></i>
                        <span class="sidebar-text">Pages CMS</span>
                    </a>
                    @endif

                    @if(hasRole('admin'))
                    <a href="{{ route('admin.team-members.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 {{ request()->routeIs('admin.team-members.*') ? 'bg-[#6a5b4f]' : '' }}">
                        <i class="fas fa-users w-5 mr-3"></i>
                        <span class="sidebar-text">Équipe</span>
                    </a>
                    @endif
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                                         <!-- Mobile menu button -->
                     <button id="mobile-menu-toggle" class="block lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-opacity-50 rounded-lg p-2 transition-all duration-200" title="Menu mobile">
                         <i class="fas fa-bars text-xl"></i>
                     </button>

                    <!-- Page Title -->
                    <h2 class="text-xl font-semibold text-gray-800 hidden sm:block">
                        @yield('page-title', 'Dashboard')
                    </h2>

                    <!-- Right side menu -->
                    <div class="flex items-center space-x-4">
                        <!-- Messages -->
                        @if(hasRole('admin'))
                        <div class="relative">
                            <a href="{{ route('admin.messages.index') }}" class="text-gray-600 hover:text-gray-900 relative">
                                <i class="fas fa-envelope text-xl"></i>
                                @php
                                    $unreadCount = \App\Models\Message::where('read', false)->count();
                                @endphp
                                @if($unreadCount > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                        @endif

                        <!-- User dropdown -->
                        <div class="relative">
                            <button id="user-dropdown-toggle" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                                <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-gray-200">
                                    <img src="{{ auth()->user()->profile_image_url }}" 
                                         alt="Photo de profil" 
                                         class="w-full h-full object-cover">
                                </div>
                                <span class="hidden md:block text-sm font-medium">
                                {{ auth()->user()->name }}
                                @if(isAdmin())
                                    <span class="ml-2 px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">(Admin)</span>
                                    @elseif(isCustomer())
                                        <span class="ml-2 px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">(Client)</span>
                                @endif
                                </span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>

                            <!-- Dropdown menu -->
                            <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i>
                                    Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-sm flex items-center">
                        <i class="fas fa-check-circle mr-2 text-green-600"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-sm flex items-center">
                        <i class="fas fa-exclamation-circle mr-2 text-red-600"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-sm">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>
                            <span class="font-medium">Erreurs de validation :</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

    @livewireScripts

    <script>
        document.addEventListener('DOMContentLoaded', function() {
                         // Elements
             const sidebar = document.getElementById('sidebar');
             const toggleBtn = document.getElementById('toggle-sidebar');
             const mobileToggleBtn = document.getElementById('mobile-menu-toggle');
             const mobileOverlay = document.getElementById('mobile-overlay');
             const sidebarTexts = document.querySelectorAll('.sidebar-text');
             const userDropdownToggle = document.getElementById('user-dropdown-toggle');
             const userDropdown = document.getElementById('user-dropdown');

            // Sidebar state
            let sidebarCollapsed = false;

                         // Toggle sidebar function
             function toggleSidebar() {
                 sidebarCollapsed = !sidebarCollapsed;
                 
                 if (sidebarCollapsed) {
                     // Collapse sidebar
                     sidebar.style.width = '80px';
                     sidebarTexts.forEach(text => {
                         text.style.display = 'none';
                     });
                     toggleBtn.innerHTML = '<i class="fas fa-chevron-right text-xl"></i>';
                     toggleBtn.title = 'Étendre le menu';
                 } else {
                     // Expand sidebar
                     sidebar.style.width = '256px';
                     sidebarTexts.forEach(text => {
                         text.style.display = 'block';
                     });
                     toggleBtn.innerHTML = '<i class="fas fa-bars text-xl"></i>';
                     toggleBtn.title = 'Réduire le menu';
                 }

                 // Save state to localStorage
                 localStorage.setItem('sidebarCollapsed', sidebarCollapsed);
             }

                         // Mobile sidebar functions
             function openMobileSidebar() {
                 if (window.innerWidth < 1024) {
                     sidebar.style.transform = 'translateX(0)';
                     mobileOverlay.classList.remove('hidden');
                     document.body.style.overflow = 'hidden';
                 }
             }

             function closeMobileSidebar() {
                 if (window.innerWidth < 1024) {
                     sidebar.style.transform = 'translateX(-100%)';
                     mobileOverlay.classList.add('hidden');
                     document.body.style.overflow = 'auto';
                 }
             }

            // Event listeners
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleSidebar();
                });
            }

                         if (mobileToggleBtn) {
                 mobileToggleBtn.addEventListener('click', function(e) {
                     e.preventDefault();
                     e.stopPropagation();
                     openMobileSidebar();
                 });
             }



             if (mobileOverlay) {
                 mobileOverlay.addEventListener('click', function(e) {
                     e.preventDefault();
                     closeMobileSidebar();
                 });
             }

            // User dropdown functionality
            if (userDropdownToggle && userDropdown) {
                userDropdownToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userDropdownToggle.contains(e.target) && !userDropdown.contains(e.target)) {
                        userDropdown.classList.add('hidden');
                    }
                });
            }

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeMobileSidebar();
                }
            });

                         // Initialize sidebar state
             function initializeSidebar() {
                 const savedState = localStorage.getItem('sidebarCollapsed');
                 
                 if (window.innerWidth >= 1024) {
                     // Desktop: restore saved state or default to expanded
                     sidebarCollapsed = savedState === 'true';
                     
                     if (sidebarCollapsed) {
                         sidebar.style.width = '80px';
                         sidebarTexts.forEach(text => {
                             text.style.display = 'none';
                         });
                         toggleBtn.innerHTML = '<i class="fas fa-chevron-right text-xl"></i>';
                         toggleBtn.title = 'Étendre le menu';
                     } else {
                         sidebar.style.width = '256px';
                         sidebarTexts.forEach(text => {
                             text.style.display = 'block';
                         });
                         toggleBtn.innerHTML = '<i class="fas fa-bars text-xl"></i>';
                         toggleBtn.title = 'Réduire le menu';
                     }
                     
                     // Ensure sidebar is visible on desktop
                     sidebar.style.transform = 'translateX(0)';
                     sidebar.style.position = 'relative';
                     sidebar.style.left = 'auto';
                     sidebar.style.top = 'auto';
                     sidebar.style.height = 'auto';
                     sidebar.style.zIndex = 'auto';
                 } else {
                     // Mobile: always collapsed and hidden
                     sidebar.style.position = 'fixed';
                     sidebar.style.left = '0';
                     sidebar.style.top = '0';
                     sidebar.style.height = '100vh';
                     sidebar.style.zIndex = '50';
                     sidebar.style.transform = 'translateX(-100%)';
                     sidebar.style.width = '256px';
                     sidebarTexts.forEach(text => {
                         text.style.display = 'block';
                     });
                     toggleBtn.innerHTML = '<i class="fas fa-bars text-xl"></i>';
                 }
             }

                         // Handle window resize
             window.addEventListener('resize', function() {
                 const wasMobile = window.innerWidth < 1024;
                 const isMobile = window.innerWidth < 1024;
                 
                 // If switching from mobile to desktop, close mobile sidebar
                 if (wasMobile && !isMobile) {
                     closeMobileSidebar();
                 }
                 
                 initializeSidebar();
             });

            // Initialize on load
            initializeSidebar();
        });
    </script>
</body>
</html>
