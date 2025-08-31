<x-layouts.admin>
    <x-slot name="page-title">Membres de l'équipe</x-slot>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-users text-[#7a6b5f] mr-3"></i>
                        Membres de l'équipe
                    </h1>
                    <p class="text-gray-600 mt-2">Gérez les membres de votre équipe et leurs informations</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="bg-[#7a6b5f] bg-opacity-10 px-4 py-2 rounded-lg">
                        <span class="text-[#7a6b5f] font-semibold">{{ $teamMembers->count() }}</span>
                        <span class="text-gray-600 text-sm ml-1">membres</span>
                    </div>
                    <a href="{{ route('admin.team-members.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white text-sm font-medium rounded-lg hover:bg-[#6a5b4f] focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Ajouter un membre
                    </a>
                </div>
            </div>

            <!-- Messages de succès/erreur -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-3"></i>
                        <div>
                            <p class="text-green-800 font-medium">Succès !</p>
                            <p class="text-green-700 text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                        <div>
                            <p class="text-red-800 font-medium">Erreur !</p>
                            <p class="text-red-700 text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Contenu principal -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @if($teamMembers->count() > 0)
                <!-- Tableau des membres -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-image mr-2"></i>
                                        Photo
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-user mr-2"></i>
                                        Nom & Poste
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-envelope mr-2"></i>
                                        Contact
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-sort-numeric-up mr-2"></i>
                                        Ordre
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-toggle-on mr-2"></i>
                                        Statut
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-cogs mr-2"></i>
                                        Actions
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($teamMembers as $member)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <!-- Photo -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-gray-200">
                                                @if($member->photo)
                                                    <img src="{{ asset('storage/' . $member->photo) }}" 
                                                         alt="{{ $member->name }}" 
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                                        <i class="fas fa-user text-gray-400"></i>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Nom & Poste -->
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $member->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $member->position }}</div>
                                        </div>
                                    </td>

                                    <!-- Contact -->
                                    <td class="px-6 py-4">
                                        <div class="space-y-1">
                                            @if($member->email)
                                                <div class="text-sm text-gray-900">
                                                    <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                                    {{ $member->email }}
                                                </div>
                                            @endif
                                            @if($member->phone)
                                                <div class="text-sm text-gray-900">
                                                    <i class="fas fa-phone text-gray-400 mr-2"></i>
                                                    {{ $member->phone }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Ordre -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $member->order }}
                                        </span>
                                    </td>

                                    <!-- Statut -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($member->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Actif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>
                                                Inactif
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('admin.team-members.show', $member) }}" 
                                               class="text-blue-600 hover:text-blue-900 transition-colors duration-200"
                                               title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.team-members.edit', $member) }}" 
                                               class="text-indigo-600 hover:text-indigo-900 transition-colors duration-200"
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.team-members.destroy', $member) }}" 
                                                  method="POST" 
                                                  class="inline"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre de l\'équipe ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-900 transition-colors duration-200"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- État vide -->
                <div class="text-center py-12">
                    <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun membre d'équipe</h3>
                    <p class="text-gray-500 mb-6">Commencez par ajouter votre premier membre d'équipe</p>
                    <a href="{{ route('admin.team-members.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white text-sm font-medium rounded-lg hover:bg-[#6a5b4f] focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Ajouter le premier membre
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>

