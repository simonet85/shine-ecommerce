<x-layouts.admin>
    <x-slot name="page-title">Pages CMS</x-slot>

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Pages CMS</h1>
                <p class="text-gray-600 mt-2">Gérez le contenu de vos pages principales</p>
            </div>
            <a href="{{ route('admin.pages.create') }}" class="bg-[#7a6b5f] text-white px-4 py-2 rounded-md hover:bg-[#7a6b5f]/80 focus:outline-none focus:ring-2 focus:ring-[#7a6b5f]">
                Nouvelle page
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pages as $page)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $page->title }}</h3>
                            <span class="px-2 py-1 text-xs rounded-full {{ $page->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $page->active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($page->content, 100) }}</p>
                        
                        <div class="text-sm text-gray-500 mb-4">
                            <p><strong>Slug:</strong> {{ $page->slug }}</p>
                            <p><strong>Hero:</strong> {{ $page->hero_title }}</p>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('admin.pages.show', $page) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Voir
                            </a>
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-green-600 hover:text-green-800 text-sm font-medium">
                                Modifier
                            </a>
                            <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette page ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($pages->isEmpty())
            <div class="text-center py-12">
                <div class="text-gray-400 text-6xl mb-4">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune page trouvée</h3>
                <p class="text-gray-600 mb-6">Commencez par créer votre première page CMS.</p>
                <a href="{{ route('admin.pages.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Créer une page
                </a>
            </div>
        @endif
    </div>
</x-layouts.admin>

