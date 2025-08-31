<x-layouts.app>
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center">
                <h1 class="section-title">Nos Catégories</h1>
                <p class="section-subtitle">
                    Explorez notre gamme complète de produits cosmétiques naturels
                </p>
            </div>
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach(\App\Models\Category::all() as $category)
                    <div class="card hover-lift group">
                        <div class="relative overflow-hidden">
                            <img src="{{ asset('images/categories/' . strtolower(str_replace(' ', '-', $category->name)) . '.jpg') }}" 
                                 alt="{{ $category->name }}" 
                                 class="w-full h-64 object-cover"
                                 onerror="this.src='https://images.unsplash.com/photo-1556228720-195a672e8a03?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'">
                            <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition-all duration-300"></div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2 text-gray-800">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                {{ $category->description }}
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-[#7a6b5f] font-medium">{{ $category->products->count() }} produits</span>
                                <a href="{{ route('category.show', $category->slug) }}" class="btn btn-secondary">
                                    Explorer
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
