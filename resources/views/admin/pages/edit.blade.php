<x-layouts.admin>
    <x-slot name="page-title">Modifier {{ $page->title }}</x-slot>

    <div class="container mx-auto px-4 py-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Modifier {{ $page->title }}</h1>
            <p class="text-gray-600 mt-2">Modifiez le contenu et les sections de cette page</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Informations de base -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Informations de base</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Titre de la page</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $page->slug) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="hero_title" class="block text-sm font-medium text-gray-700 mb-2">Titre du hero</label>
                        <input type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $page->hero_title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="hero_subtitle" class="block text-sm font-medium text-gray-700 mb-2">Sous-titre du hero</label>
                        <input type="text" name="hero_subtitle" id="hero_subtitle" value="{{ old('hero_subtitle', $page->hero_subtitle) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="hero_image" class="block text-sm font-medium text-gray-700 mb-2">Image du hero</label>
                        <input type="file" name="hero_image" id="hero_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @if($page->hero_image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $page->hero_image) }}" alt="Image hero actuelle" class="h-32 object-cover rounded">
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="cta_text" class="block text-sm font-medium text-gray-700 mb-2">Texte du bouton CTA</label>
                        <input type="text" name="cta_text" id="cta_text" value="{{ old('cta_text', $page->cta_text) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="cta_url" class="block text-sm font-medium text-gray-700 mb-2">URL du bouton CTA</label>
                        <input type="text" name="cta_url" id="cta_url" value="{{ old('cta_url', $page->cta_url) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Contenu principal</label>
                        <textarea name="content" id="content" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('content', $page->content) }}</textarea>
                    </div>

                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="active" value="1" {{ old('active', $page->active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Page active</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Sections -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Sections de la page</h2>
                
                @foreach($page->sections as $section)
                    <div class="border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">{{ $section->title }}</h3>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs rounded-full {{ $section->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $section->active ? 'Active' : 'Inactive' }}
                                </span>
                                <button type="button" onclick="toggleSection('section-{{ $section->id }}')" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>

                        <div id="section-{{ $section->id }}" class="hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                                    <input type="text" name="sections[{{ $section->id }}][title]" value="{{ $section->title }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                                    <input type="text" value="{{ $section->type }}" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50" readonly>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Contenu</label>
                                    <textarea name="sections[{{ $section->id }}][content]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $section->content }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                                    <input type="file" name="sections[{{ $section->id }}][image]" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    @if($section->image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $section->image) }}" alt="Image de la section" class="h-24 object-cover rounded">
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="sections[{{ $section->id }}][active]" value="1" {{ $section->active ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-700">Section active</span>
                                    </label>
                                </div>

                                @if($section->type === 'values' || $section->type === 'team')
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Cartes (JSON)</label>
                                        <textarea name="sections[{{ $section->id }}][cards]" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm">{{ json_encode($section->cards, JSON_PRETTY_PRINT) }}</textarea>
                                        <p class="text-sm text-gray-500 mt-1">Format JSON pour les cartes de cette section</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.pages.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Annuler
                </a>
                <button type="submit" class="bg-[#7a6b5f] text-white px-6 py-2 rounded-md hover:bg-[#7a6b5f]focus:outline-none focus:ring-2 focus:ring-[#7a6b5f]/80">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

    <script>
        function toggleSection(sectionId) {
            const section = document.getElementById(sectionId);
            const button = section.previousElementSibling.querySelector('button i');
            
            if (section.classList.contains('hidden')) {
                section.classList.remove('hidden');
                button.classList.remove('fa-chevron-down');
                button.classList.add('fa-chevron-up');
            } else {
                section.classList.add('hidden');
                button.classList.remove('fa-chevron-up');
                button.classList.add('fa-chevron-down');
            }
        }
    </script>
</x-layouts.admin>

