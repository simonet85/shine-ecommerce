<x-layouts.admin>
    <x-slot name="page-title">Détails du membre</x-slot>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user text-[#7a6b5f] mr-3"></i>
                        Détails du membre
                    </h1>
                    <p class="text-gray-600 mt-2">Informations détaillées sur {{ $teamMember->name }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.team-members.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour
                    </a>
                    <a href="{{ route('admin.team-members.edit', $teamMember) }}" 
                       class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white text-sm font-medium rounded-lg hover:bg-[#6a5b4f] focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier
                    </a>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Photo et informations principales -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="text-center mb-6">
                        <div class="w-32 h-32 mx-auto rounded-full overflow-hidden border-4 border-gray-200 mb-4">
                            @if($teamMember->photo)
                                <img src="{{ asset('storage/' . $teamMember->photo) }}" 
                                     alt="{{ $teamMember->name }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-user text-4xl text-gray-400"></i>
                                </div>
                            @endif
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $teamMember->name }}</h2>
                        <p class="text-lg text-[#7a6b5f] font-medium">{{ $teamMember->position }}</p>
                    </div>

                    <!-- Statut -->
                    <div class="mb-6">
                        <div class="flex items-center justify-center">
                            @if($teamMember->is_active)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Actif
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-2"></i>
                                    Inactif
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Ordre d'affichage -->
                    <div class="text-center">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-sort-numeric-up mr-2"></i>
                            Ordre : {{ $teamMember->order }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Informations détaillées -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-[#7a6b5f] mr-3"></i>
                        Informations détaillées
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Contact -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Contact</h4>
                            
                            @if($teamMember->email)
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-[#7a6b5f] bg-opacity-20 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-envelope text-[#7a6b5f]"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Email</p>
                                        <p class="text-gray-900">{{ $teamMember->email }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($teamMember->phone)
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-[#7a6b5f] bg-opacity-20 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-phone text-[#7a6b5f]"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Téléphone</p>
                                        <p class="text-gray-900">{{ $teamMember->phone }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Réseaux sociaux -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Réseaux sociaux</h4>
                            
                            @if($teamMember->linkedin)
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-600 bg-opacity-20 rounded-lg flex items-center justify-center">
                                        <i class="fab fa-linkedin text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">LinkedIn</p>
                                        <a href="{{ $teamMember->linkedin }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                            Voir le profil
                                        </a>
                                    </div>
                                </div>
                            @endif

                            @if($teamMember->twitter)
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-400 bg-opacity-20 rounded-lg flex items-center justify-center">
                                        <i class="fab fa-twitter text-blue-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Twitter</p>
                                        <a href="{{ $teamMember->twitter }}" target="_blank" class="text-blue-400 hover:text-blue-600">
                                            Voir le profil
                                        </a>
                                    </div>
                                </div>
                            @endif

                            @if($teamMember->instagram)
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-pink-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                        <i class="fab fa-instagram text-pink-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Instagram</p>
                                        <a href="{{ $teamMember->instagram }}" target="_blank" class="text-pink-500 hover:text-pink-700">
                                            Voir le profil
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    @if($teamMember->description)
                        <div class="mt-8">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Description</h4>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-700 leading-relaxed">{{ $teamMember->description }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Informations techniques -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Informations techniques</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">Créé le :</span>
                                <span class="text-gray-900 ml-2">{{ $teamMember->created_at->format('d/m/Y à H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Modifié le :</span>
                                <span class="text-gray-900 ml-2">{{ $teamMember->updated_at->format('d/m/Y à H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>

