<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Modifier le Coursier</h1>
                <p class="mt-1 text-sm text-gray-600">{{ $courier->name }}</p>
            </div>
            <a href="{{ route('admin.couriers.show', $courier) }}" class="inline-flex items-center px-3 py-2 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-1"></i>
                Retour
            </a>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <form action="{{ route('admin.couriers.update', $courier) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Personal Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">Informations personnelles</h3>
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $courier->name) }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $courier->email) }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $courier->phone) }}" required
                                   placeholder="+225 0701234567"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Vehicle Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">Informations du véhicule</h3>
                        
                        <div>
                            <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-1">Type de véhicule *</label>
                            <select name="vehicle_type" id="vehicle_type" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                                <option value="">Sélectionnez un type</option>
                                <option value="Moto" {{ old('vehicle_type', $courier->vehicle_type) === 'Moto' ? 'selected' : '' }}>Moto</option>
                                <option value="Voiture" {{ old('vehicle_type', $courier->vehicle_type) === 'Voiture' ? 'selected' : '' }}>Voiture</option>
                                <option value="Scooter" {{ old('vehicle_type', $courier->vehicle_type) === 'Scooter' ? 'selected' : '' }}>Scooter</option>
                                <option value="Vélo" {{ old('vehicle_type', $courier->vehicle_type) === 'Vélo' ? 'selected' : '' }}>Vélo</option>
                                <option value="Camionnette" {{ old('vehicle_type', $courier->vehicle_type) === 'Camionnette' ? 'selected' : '' }}>Camionnette</option>
                            </select>
                            @error('vehicle_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="vehicle_number" class="block text-sm font-medium text-gray-700 mb-1">Numéro du véhicule *</label>
                            <input type="text" name="vehicle_number" id="vehicle_number" value="{{ old('vehicle_number', $courier->vehicle_number) }}" required
                                   placeholder="AB-123-CD"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @error('vehicle_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Status and Availability -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Statut et disponibilité</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut *</label>
                            <select name="status" id="status" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                                <option value="">Sélectionnez un statut</option>
                                <option value="active" {{ old('status', $courier->status) === 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ old('status', $courier->status) === 'inactive' ? 'selected' : '' }}>Inactif</option>
                                <option value="on_delivery" {{ old('status', $courier->status) === 'on_delivery' ? 'selected' : '' }}>En livraison</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <div class="flex items-center h-5">
                                <input type="checkbox" name="availability" id="availability" value="1" 
                                       {{ old('availability', $courier->availability) ? 'checked' : '' }}
                                       class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="availability" class="font-medium text-gray-700">Disponible pour les livraisons</label>
                                <p class="text-gray-500">Cochez cette case si le coursier est disponible</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.couriers.show', $courier) }}" class="px-3 py-2 border border-gray-300 rounded-md text-gray-700 text-sm hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" class="px-4 py-2 bg-[#7a6b5f] text-white text-sm rounded-md hover:bg-[#6a5b4f] transition-colors duration-200">
                        <i class="fas fa-save mr-1"></i>
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
