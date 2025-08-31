<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Modifier le Produit</h1>
                <p class="mt-1 text-sm text-gray-600">Modifiez les informations du produit</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à la liste
            </a>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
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
                                Nom du produit <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                                   placeholder="Nom du produit...">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Catégorie <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id" id="category_id" required
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200">
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                Prix (FCFA) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                                   placeholder="0.00">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div>
                            <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">
                                Stock <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                                   placeholder="0">
                            @error('stock')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4" required
                                  class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200"
                                  placeholder="Description du produit...">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                            Image du produit
                        </label>
                        @if($product->image_path && file_exists(public_path($product->image_path)))
                            <div class="mb-3">
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded-lg border">
                                <p class="text-xs text-gray-500 mt-1">Image actuelle</p>
                            </div>
                        @elseif($product->image_path)
                            <div class="mb-3">
                                <div class="w-32 h-32 bg-gray-200 rounded-lg border flex items-center justify-center">
                                    <div class="text-center">
                                        <i class="fas fa-image text-gray-400 text-lg mb-1"></i>
                                        <p class="text-xs text-gray-500">Image non trouvée</p>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Image actuelle (fichier manquant)</p>
                            </div>
                        @endif
                        <input type="file" name="image" id="image" accept="image/*"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent transition-all duration-200">
                        <p class="mt-1 text-xs text-gray-500">Formats acceptés: JPEG, PNG, JPG, GIF (max 2MB)</p>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                                <!-- Ingredients Selection -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">
                        <i class="fas fa-leaf mr-2 text-[#7a6b5f]"></i>
                        Ingrédients
                    </h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Sélectionner les ingrédients
                        </label>
                        <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @forelse($ingredients as $ingredient)
                                    <label class="flex items-center space-x-3 p-3 hover:bg-white rounded-lg transition-colors duration-200 border border-transparent hover:border-gray-200">
                                        <input type="checkbox" name="ingredient_ids[]" value="{{ $ingredient->id }}" 
                                               {{ in_array($ingredient->id, old('ingredient_ids', $product->ingredientRelations()->pluck('ingredients.id')->toArray())) ? 'checked' : '' }}
                                               class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex-shrink-0 h-8 w-8 bg-[#7a6b5f] bg-opacity-10 rounded-lg flex items-center justify-center">
                                                <i class="{{ $ingredient->icon ?? 'fas fa-leaf' }} text-white text-sm"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <span class="text-sm font-medium text-gray-900">{{ $ingredient->name }}</span>
                                                @if($ingredient->benefits)
                                                    <p class="text-xs text-gray-500 mt-1">{{ Str::limit($ingredient->benefits, 60) }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <div class="col-span-2 text-center py-8">
                                        <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <i class="fas fa-leaf text-gray-400 text-lg"></i>
                                        </div>
                                        <p class="text-gray-500 text-sm">Aucun ingrédient disponible</p>
                                        <p class="text-gray-400 text-xs mt-1">Créez d'abord des ingrédients dans la section Ingrédients</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Sélectionnez les ingrédients associés à ce produit. Les ingrédients sélectionnés apparaîtront sur la page produit.
                        </p>
                    </div>
                </div>

                <!-- Skin Types -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">
                        <i class="fas fa-user mr-2 text-[#7a6b5f]"></i>
                        Types de peau
                    </h3>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @php
                            $skinTypes = [
                                'normale' => 'Peau normale',
                                'seche' => 'Peau sèche',
                                'grasse' => 'Peau grasse',
                                'mixte' => 'Peau mixte',
                                'sensible' => 'Peau sensible',
                                'mature' => 'Peau mature',
                                'acneique' => 'Peau acnéique',
                                'tous' => 'Tous types'
                            ];
                            $currentSkinTypes = is_array($product->skin_types) ? $product->skin_types : [];
                        @endphp
                        
                        @foreach($skinTypes as $value => $label)
                            <label class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                <input type="checkbox" name="skin_types[]" value="{{ $value }}" 
                                       {{ in_array($value, old('skin_types', $currentSkinTypes)) ? 'checked' : '' }}
                                       class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                                <span class="text-sm text-gray-900">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Featured Types -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">
                        <i class="fas fa-star mr-2 text-[#7a6b5f]"></i>
                        Produits en vedette
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @php
                            $featuredTypes = [
                                'bestseller' => 'Meilleures ventes',
                                'popular' => 'Populaire',
                                'spotlight' => 'À la une'
                            ];
                            $currentFeaturedTypes = is_array($product->featured_types) ? $product->featured_types : [];
                        @endphp
                        
                        @foreach($featuredTypes as $value => $label)
                            <label class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                <input type="checkbox" name="featured_types[]" value="{{ $value }}" 
                                       {{ in_array($value, old('featured_types', $currentFeaturedTypes)) ? 'checked' : '' }}
                                       class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                                <span class="text-sm text-gray-900">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">
                        <i class="fas fa-toggle-on mr-2 text-[#7a6b5f]"></i>
                        Statut
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="checkbox" name="active" id="active" value="1" 
                                   {{ old('active', $product->active) ? 'checked' : '' }}
                                   class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                            <label for="active" class="ml-2 block text-sm text-gray-900">
                                Produit actif
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="featured" id="featured" value="1" 
                                   {{ old('featured', $product->featured) ? 'checked' : '' }}
                                   class="h-4 w-4 text-[#7a6b5f] focus:ring-[#7a6b5f] border-gray-300 rounded">
                            <label for="featured" class="ml-2 block text-sm text-gray-900">
                                Produit en vedette
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.products.index') }}" 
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
