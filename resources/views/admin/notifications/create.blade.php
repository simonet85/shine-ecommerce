<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Nouvelle Notification</h1>
                <p class="mt-1 text-sm text-gray-600">Créez une nouvelle notification pour vos utilisateurs</p>
            </div>
            <a href="{{ route('admin.notifications.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-1"></i>
                Retour à la liste
            </a>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <form action="{{ route('admin.notifications.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">Informations de base</h3>
                        
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Titre *</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                   placeholder="Titre de la notification"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @error('title')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                            <select name="type" id="type" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                                <option value="">Sélectionnez un type</option>
                                <option value="info" {{ old('type') === 'info' ? 'selected' : '' }}>Information</option>
                                <option value="success" {{ old('type') === 'success' ? 'selected' : '' }}>Succès</option>
                                <option value="warning" {{ old('type') === 'warning' ? 'selected' : '' }}>Avertissement</option>
                                <option value="error" {{ old('type') === 'error' ? 'selected' : '' }}>Erreur</option>
                                <option value="promotion" {{ old('type') === 'promotion' ? 'selected' : '' }}>Promotion</option>
                                <option value="product" {{ old('type') === 'product' ? 'selected' : '' }}>Produit</option>
                                <option value="system" {{ old('type') === 'system' ? 'selected' : '' }}>Système</option>
                                <option value="stock" {{ old('type') === 'stock' ? 'selected' : '' }}>Stock</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="target_audience" class="block text-sm font-medium text-gray-700 mb-1">Audience cible *</label>
                            <select name="target_audience" id="target_audience" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                                <option value="">Sélectionnez une audience</option>
                                <option value="all" {{ old('target_audience') === 'all' ? 'selected' : '' }}>Tous les utilisateurs</option>
                                <option value="customers" {{ old('target_audience') === 'customers' ? 'selected' : '' }}>Clients uniquement</option>
                                <option value="admins" {{ old('target_audience') === 'admins' ? 'selected' : '' }}>Administrateurs uniquement</option>
                            </select>
                            @error('target_audience')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Scheduling -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">Programmation</h3>
                        
                        <div>
                            <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-1">Date et heure programmée</label>
                            <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Laissez vide pour envoyer immédiatement</p>
                            @error('scheduled_at')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <div class="flex items-center h-5">
                                <input type="checkbox" name="active" id="active" value="1" 
                                       {{ old('active', true) ? 'checked' : '' }}
                                       class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="active" class="font-medium text-gray-700">Notification active</label>
                                <p class="text-gray-500">Cochez cette case pour activer la notification</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Message</h3>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Contenu du message *</label>
                        <textarea name="message" id="message" rows="6" required
                                  placeholder="Contenu détaillé de la notification..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.notifications.index') }}" class="px-3 py-2 border border-gray-300 rounded-md text-gray-700 text-sm hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" class="px-4 py-2 bg-[#7a6b5f] text-white text-sm rounded-md hover:bg-[#6a5b4f] transition-colors duration-200">
                        <i class="fas fa-save mr-1"></i>
                        Créer la notification
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
