<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Modifier l'Ingrédient</h1>
                <p class="mt-1 text-sm text-gray-600">Modifiez les informations de l'ingrédient</p>
            </div>
            <a href="{{ route('admin.ingredients.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à la liste
            </a>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <form action="{{ route('admin.ingredients.update', $ingredient) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">
                        <i class="fas fa-info-circle mr-2 text-[#7a6b5f]"></i>
                        Informations de base
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nom de l'ingrédient <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $ingredient->name) }}" 
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: Aloe Vera, Huile de jojoba...">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Icon -->
                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                                Icône FontAwesome
                            </label>
                            <input type="text" name="icon" id="icon" value="{{ old('icon', $ingredient->icon) }}" 
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                                   placeholder="fas fa-leaf">
                            <p class="mt-1 text-xs text-gray-500">Ex: fas fa-leaf, fas fa-tint, fas fa-star...</p>
                            @error('icon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4" 
                                  class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                                  placeholder="Décrivez les propriétés et effets de cet ingrédient...">{{ old('description', $ingredient->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Benefits -->
                    <div>
                        <label for="benefits" class="block text-sm font-medium text-gray-700 mb-2">
                            Bénéfices principaux
                        </label>
                        <input type="text" name="benefits" id="benefits" value="{{ old('benefits', $ingredient->benefits) }}" 
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                               placeholder="Ex: Hydratation, Apaisement, Anti-âge...">
                        <p class="mt-1 text-xs text-gray-500">Séparez les bénéfices par des virgules</p>
                        @error('benefits')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">
                        <i class="fas fa-toggle-on mr-2 text-[#7a6b5f]"></i>
                        Statut
                    </h3>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="active" id="active" value="1" 
                               {{ old('active', $ingredient->active) ? 'checked' : '' }}
                               class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                        <label for="active" class="ml-2 block text-sm text-gray-900">
                            Ingrédient actif
                        </label>
                    </div>
                    <p class="text-xs text-gray-500">Les ingrédients inactifs ne seront pas disponibles pour les produits</p>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.ingredients.index') }}" 
                       class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-all duration-200 font-medium flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
