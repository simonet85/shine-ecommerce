<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Messages</h1>
                <p class="mt-1 text-sm text-gray-600">Gérez les messages du formulaire de contact</p>
            </div>
            <div class="flex items-center space-x-3">
                <form action="{{ route('admin.messages.mark-all-read') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors duration-200">
                        <i class="fas fa-check-double mr-1"></i>
                        Tout marquer comme lu
                    </button>
                </form>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
            <form method="GET" class="flex flex-col lg:flex-row items-end gap-4">
                <div class="flex-1 min-w-0">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           placeholder="Nom, email ou sujet..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                </div>
                
                <div class="flex-1 min-w-0">
                    <label for="read" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select name="read" id="read" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                        <option value="">Tous les messages</option>
                        <option value="unread" {{ request('read') === 'unread' ? 'selected' : '' }}>Non lus</option>
                        <option value="read" {{ request('read') === 'read' ? 'selected' : '' }}>Lus</option>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-2 bg-[#7a6b5f] text-white text-sm rounded-md hover:bg-[#6a5b4f] transition-colors duration-200 whitespace-nowrap">
                        <i class="fas fa-search mr-2"></i>
                        Filtrer
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Expéditeur</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Sujet</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Contact</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/8">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12">Statut</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($messages as $message)
                            <tr class="hover:bg-gray-50 {{ !$message->read ? 'bg-blue-50' : '' }}">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-[#7a6b5f] bg-opacity-20 flex items-center justify-center">
                                                <i class="fas fa-user text-[#7a6b5f]"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $message->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $message->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $message->subject }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($message->message, 50) }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($message->phone)
                                        <div class="text-sm text-gray-900">{{ $message->phone }}</div>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $message->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($message->read)
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Lu
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-envelope mr-1"></i>
                                            Non lu
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('admin.messages.show', $message) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-white bg-[#6a5b4f] rounded-md hover:bg-[#6a5b4f] transition-colors duration-200"
                                           title="Voir détails">
                                            <i class="fas fa-eye mr-1"></i>
                                            Voir
                                        </a>
                                        @if(!$message->read)
                                            <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-600 bg-green-50 rounded-md hover:bg-green-100 transition-colors duration-200"
                                                        title="Marquer comme lu">
                                                    <i class="fas fa-check mr-1"></i>
                                                    Marquer lu
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" 
                                              class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100 transition-colors duration-200"
                                                    title="Supprimer">
                                                <i class="fas fa-trash mr-1"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-envelope text-4xl mb-4"></i>
                                        <p class="text-lg font-medium">Aucun message trouvé</p>
                                        <p class="text-sm">Aucun message ne correspond à vos critères de recherche.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($messages->hasPages())
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 px-6 py-4">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>

