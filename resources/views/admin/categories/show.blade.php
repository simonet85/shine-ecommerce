<x-layouts.admin>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Détails de la Catégorie</h1>
                <p class="mt-1 text-sm text-gray-600">Informations complètes sur la catégorie</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex items-center px-4 py-2 bg-[#7a6b5f] text-white rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour
                </a>
            </div>
        </div>

        <!-- Category Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Category Image -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Image de la catégorie</h3>
                    @if($category->image_path)
                        <img src="{{ asset($category->image_path) }}" alt="{{ $category->name }}" class="w-full h-64 object-cover rounded-lg">
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tag text-4xl text-gray-400"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Category Information -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Informations de la catégorie</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Nom</label>
                                <p class="text-sm text-gray-900 font-medium">{{ $category->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Slug</label>
                                <p class="text-sm text-gray-900">{{ $category->slug }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Nombre de produits</label>
                                <p class="text-sm text-gray-900">{{ $category->products_count ?? 0 }} produits</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Date de création</label>
                                <p class="text-sm text-gray-900">{{ $category->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        @if($category->description)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Description</label>
                                <p class="text-sm text-gray-900">{{ $category->description }}</p>
                            </div>
                        @endif

                        <div class="pt-4 border-t border-gray-200">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Dernière modification</label>
                                <p class="text-sm text-gray-900">{{ $category->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products in this category -->
        @if($category->products && $category->products->count() > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Produits dans cette catégorie</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($category->products->take(6) as $product)
                            <div class="border rounded-lg p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 h-12 w-12">
                                        @if($product->image_path)
                                            <img class="h-12 w-12 rounded-lg object-cover" 
                                                 src="{{ asset($product->image_path) }}" 
                                                 alt="{{ $product->name }}">
                                        @else
                                            <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-box text-gray-400"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                                        <p class="text-sm text-gray-500">{{ formatPrice($product->price) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($category->products->count() > 6)
                        <div class="mt-4 text-center">
                            <p class="text-sm text-gray-500">Et {{ $category->products->count() - 6 }} autres produits...</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-layouts.admin>
