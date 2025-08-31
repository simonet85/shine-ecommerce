<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Détails du Message</h1>
                <p class="mt-1 text-sm text-gray-600">{{ $message->subject }}</p>
            </div>
            <div class="flex items-center space-x-3">
                @if(!$message->read)
                    <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-check mr-1"></i>
                            Marquer comme lu
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Retour
                </a>
            </div>
        </div>

        <!-- Message Information -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sender Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-user mr-2 text-[#7a6b5f]"></i>
                    Informations de l'expéditeur
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Nom complet</label>
                        <p class="text-sm text-gray-900 font-medium">{{ $message->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Email</label>
                        <p class="text-sm text-gray-900">{{ $message->email }}</p>
                    </div>
                    @if($message->phone)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Téléphone</label>
                            <p class="text-sm text-gray-900">{{ $message->phone }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Message Details -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-[#7a6b5f]"></i>
                    Détails du message
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Sujet</label>
                        <p class="text-sm text-gray-900 font-medium">{{ $message->subject }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Date d'envoi</label>
                        <p class="text-sm text-gray-900">{{ $message->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Statut</label>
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
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-tools mr-2 text-[#7a6b5f]"></i>
                    Actions rapides
                </h3>
                <div class="space-y-3">
                    <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-reply mr-2"></i>
                        Répondre par email
                    </a>
                    @if($message->phone)
                        <a href="tel:{{ $message->phone }}" 
                           class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-phone mr-2"></i>
                            Appeler
                        </a>
                    @endif
                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" 
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition-colors duration-200">
                            <i class="fas fa-trash mr-2"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Message Content -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-envelope mr-2 text-[#7a6b5f]"></i>
                    Contenu du message
                </h3>
            </div>
            <div class="p-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-900 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>

