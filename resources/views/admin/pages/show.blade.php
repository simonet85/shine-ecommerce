<x-layouts.admin>
    <x-slot name="page-title">{{ $page->title }}</x-slot>

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $page->title }}</h1>
                <p class="text-gray-600 mt-2">Détails de la page</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.pages.edit', $page) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Modifier
                </a>
                <a href="{{ route('admin.pages.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Retour
                </a>
            </div>
        </div>

        <!-- Informations de base -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Informations de base</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre de la page</label>
                    <p class="text-gray-900">{{ $page->title }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                    <p class="text-gray-900">{{ $page->slug }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre du hero</label>
                    <p class="text-gray-900">{{ $page->hero_title ?: 'Non défini' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sous-titre du hero</label>
                    <p class="text-gray-900">{{ $page->hero_subtitle ?: 'Non défini' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Texte du bouton CTA</label>
                    <p class="text-gray-900">{{ $page->cta_text ?: 'Non défini' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">URL du bouton CTA</label>
                    <p class="text-gray-900">{{ $page->cta_url ?: 'Non défini' }}</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Contenu principal</label>
                    <p class="text-gray-900">{{ $page->content ?: 'Aucun contenu' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <span class="px-2 py-1 text-xs rounded-full {{ $page->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $page->active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                @if($page->hero_image)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Image du hero</label>
                        <img src="{{ asset('storage/' . $page->hero_image) }}" alt="Image hero" class="h-32 object-cover rounded">
                    </div>
                @endif
            </div>
        </div>

        <!-- Sections -->
        @if($page->sections->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Sections de la page</h2>
                
                <div class="space-y-4">
                    @foreach($page->sections as $section)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-medium text-gray-900">{{ $section->title }}</h3>
                                <span class="px-2 py-1 text-xs rounded-full {{ $section->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $section->active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                                    <p class="text-gray-900">{{ $section->type }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ordre</label>
                                    <p class="text-gray-900">{{ $section->order }}</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Contenu</label>
                                    <p class="text-gray-900">{{ Str::limit($section->content, 200) }}</p>
                                </div>

                                @if($section->image)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                                        <img src="{{ asset('storage/' . $section->image) }}" alt="Image de la section" class="h-24 object-cover rounded">
                                    </div>
                                @endif

                                @if($section->type === 'values' || $section->type === 'team')
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Cartes</label>
                                        <p class="text-gray-900">{{ count($section->cards) }} carte(s)</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Sections de la page</h2>
                <p class="text-gray-600">Aucune section définie pour cette page.</p>
            </div>
        @endif
    </div>
</x-layouts.admin>

