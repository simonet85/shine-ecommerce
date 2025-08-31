<x-layouts.admin>
    <x-slot name="page-title">Modifier {{ $teamMember->name }}</x-slot>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-edit text-[#7a6b5f] mr-3"></i>
                        Modifier {{ $teamMember->name }}
                    </h1>
                    <p class="text-gray-600 mt-2">Modifiez les informations de ce membre d'équipe</p>
                </div>
                <a href="{{ route('admin.team-members.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour
                </a>
            </div>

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

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                        <div>
                            <p class="text-red-800 font-medium">Erreurs de validation :</p>
                            <ul class="text-red-700 text-sm mt-1">
                                @foreach($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <form action="{{ route('admin.team-members.update', $teamMember) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Informations de base -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-user text-[#7a6b5f] mr-3"></i>
                    Informations de base
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $teamMember->name) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent" required>
                    </div>

                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-2">Poste *</label>
                        <input type="text" name="position" id="position" value="{{ old('position', $teamMember->position) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent" required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">{{ old('description', $teamMember->description) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-envelope text-[#7a6b5f] mr-3"></i>
                    Informations de contact
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $teamMember->email) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $teamMember->phone) }}" 
                               placeholder="+225 0701234567"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Réseaux sociaux -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-share-alt text-[#7a6b5f] mr-3"></i>
                    Réseaux sociaux
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="linkedin" class="block text-sm font-medium text-gray-700 mb-2">LinkedIn</label>
                        <input type="url" name="linkedin" id="linkedin" value="{{ old('linkedin', $teamMember->linkedin) }}" 
                               placeholder="https://linkedin.com/in/..."
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                    </div>

                    <div>
                        <label for="twitter" class="block text-sm font-medium text-gray-700 mb-2">Twitter</label>
                        <input type="url" name="twitter" id="twitter" value="{{ old('twitter', $teamMember->twitter) }}" 
                               placeholder="https://twitter.com/..."
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                    </div>

                    <div>
                        <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                        <input type="url" name="instagram" id="instagram" value="{{ old('instagram', $teamMember->instagram) }}" 
                               placeholder="https://instagram.com/..."
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Photo et paramètres -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-image text-[#7a6b5f] mr-3"></i>
                    Photo et paramètres
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">Photo de profil</label>
                        <input type="file" name="photo" id="photo" accept="image/*" 
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#7a6b5f] file:text-white hover:file:bg-[#6a5b4f] transition-all duration-200">
                        <p class="text-sm text-gray-500 mt-2">Format PNG, JPG recommandé. Taille max : 2MB</p>
                        
                        @if($teamMember->photo)
                            <div class="mt-4">
                                <p class="text-sm font-medium text-gray-700 mb-2">Photo actuelle :</p>
                                <div class="w-24 h-24 rounded-full overflow-hidden border-2 border-gray-200">
                                    <img src="{{ asset('storage/' . $teamMember->photo) }}" 
                                         alt="Photo actuelle" 
                                         class="w-full h-full object-cover">
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="order" class="block text-sm font-medium text-gray-700 mb-2">Ordre d'affichage</label>
                            <input type="number" name="order" id="order" value="{{ old('order', $teamMember->order) }}" min="1" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $teamMember->is_active) ? 'checked' : '' }} 
                                   class="rounded border-gray-300 text-[#7a6b5f] shadow-sm focus:border-[#7a6b5f] focus:ring focus:ring-[#7a6b5f] focus:ring-opacity-50">
                            <label for="is_active" class="ml-2 text-sm text-gray-700">Membre actif</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.team-members.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Annuler
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-6 py-3 bg-[#7a6b5f] text-white text-sm font-medium rounded-lg hover:bg-[#6a5b4f] focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:ring-offset-2 transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>

