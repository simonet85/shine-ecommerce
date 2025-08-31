<x-layouts.admin>
    <x-slot name="page-title">Paramètres du site</x-slot>

    <div class="container mx-auto px-4 py-8">
        <!-- Header avec statistiques -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-cogs text-[#7a6b5f] mr-3"></i>
                        Paramètres du site
                    </h1>
                    <p class="text-gray-600 mt-2">Configurez l'identité et les informations de votre site e-commerce</p>
                </div>
                <div class="flex items-center space-x-3">
                                         <div class="bg-[#7a6b5f] bg-opacity-10 px-4 py-2 rounded-lg">
                         <span class="text-[#7a6b5f] font-semibold">{{ $settings->flatten()->count() }}</span>
                         <span class="text-gray-600 text-sm ml-1">paramètres</span>
                     </div>
                    <div class="bg-blue-50 px-4 py-2 rounded-lg">
                        <span class="text-blue-600 font-semibold">{{ count($groups) }}</span>
                        <span class="text-gray-600 text-sm ml-1">groupes</span>
                    </div>
                </div>
            </div>

            <!-- Messages de succès/erreur -->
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

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                        <div>
                            <p class="text-red-800 font-medium">Erreur !</p>
                            <p class="text-red-700 text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-400 mr-3"></i>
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

        <!-- Actions globales -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                                         <div class="w-10 h-10 bg-[#7a6b5f] bg-opacity-10 rounded-lg flex items-center justify-center">
                         <i class="fas fa-tools text-[#7a6b5f]"></i>
                     </div>
                     <div>
                         <h3 class="text-lg font-semibold text-gray-900">Actions globales</h3>
                         <p class="text-sm text-gray-600">Gérez tous vos paramètres en une fois</p>
                     </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.settings.export') }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-download mr-2"></i>
                        Exporter
                    </a>
                    <button onclick="document.getElementById('importForm').click()" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-upload mr-2"></i>
                        Importer
                    </button>
                    <form action="{{ route('admin.settings.reset-defaults') }}" method="POST" class="inline" 
                          onsubmit="return confirm('Êtes-vous sûr de vouloir réinitialiser tous les paramètres ? Cette action est irréversible.')">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200">
                            <i class="fas fa-undo mr-2"></i>
                            Réinitialiser
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Formulaire d'import caché -->
            <form id="importForm" action="{{ route('admin.settings.import') }}" method="POST" enctype="multipart/form-data" class="hidden">
                @csrf
                <input type="file" name="settings_file" accept=".json" onchange="this.form.submit()">
            </form>
        </div>

        <!-- Navigation par groupes -->
        <div class="mb-8">
            <div class="flex flex-wrap gap-2">
                @foreach($groups as $groupKey => $groupName)
                    <button onclick="showGroup('{{ $groupKey }}')" 
                            class="group-tab px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ $loop->first ? 'bg-[#7a6b5f] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}"
                            data-group="{{ $groupKey }}">
                        <i class="fas fa-{{ \App\Helpers\SettingsHelper::getGroupIcon($groupKey) }} mr-2"></i>
                        {{ $groupName }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Contenu des groupes -->
        @foreach($groups as $groupKey => $groupName)
            <div id="group-{{ $groupKey }}" class="group-content {{ $loop->first ? '' : 'hidden' }}">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-600 to-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-700 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-xl font-semibold text-white flex items-center">
                                    <i class="fas fa-{{ \App\Helpers\SettingsHelper::getGroupIcon($groupKey) }} mr-3"></i>
                                    {{ $groupName }}
                                </h2>
                                <p class="text-white text-opacity-90 text-sm mt-1">{{ \App\Helpers\SettingsHelper::getGroupDescription($groupKey) }}</p>
                            </div>
                            <button type="submit" form="form-{{ $groupKey }}" 
                                    class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white font-medium rounded-lg hover:bg-opacity-30 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-transparent transition-all duration-200">
                                <i class="fas fa-save mr-2"></i>
                                Sauvegarder
                            </button>
                        </div>
                    </div>
                    
                    <form id="form-{{ $groupKey }}" action="{{ route('admin.settings.update-multiple') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="section" value="{{ $groupKey }}">
                        
                        <div class="p-6">
                            @if(isset($settings[$groupKey]))
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    @foreach($settings[$groupKey] as $setting)
                                        <div class="setting-item">
                                            <label for="{{ $setting->key }}" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                                <i class="fas fa-{{ \App\Helpers\SettingsHelper::getTypeIcon($setting->type) }} text-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-600 mr-2"></i>
                                                {{ $setting->label }}
                                            </label>
                                            
                                            @if($setting->type === 'image')
                                                <div class="space-y-3">
                                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-400 transition-colors duration-200">
                                                        <input type="file" name="{{ $setting->key }}" id="{{ $setting->key }}" accept="image/*" 
                                                               class="hidden" onchange="previewImage(this, '{{ $setting->key }}-preview')">
                                                        <label for="{{ $setting->key }}" class="cursor-pointer">
                                                            <i class="fas fa-cloud-upload-alt text-2xl text-gray-400 mb-2"></i>
                                                            <p class="text-sm text-gray-600">Cliquez pour sélectionner une image</p>
                                                        </label>
                                                    </div>
                                                    @if($setting->value)
                                                        <div class="flex items-center justify-center p-4 bg-gray-50 rounded-lg">
                                                            <img id="{{ $setting->key }}-preview" src="{{ $setting->image_url }}" 
                                                                 alt="{{ $setting->label }}" class="h-16 object-contain">
                                                        </div>
                                                    @endif
                                                </div>
                                            @elseif($setting->type === 'textarea')
                                                <textarea name="{{ $setting->key }}" id="{{ $setting->key }}" rows="4" 
                                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-500 focus:border-transparent transition-all duration-200"
                                                          placeholder="{{ $setting->description }}">{{ $setting->value }}</textarea>
                                            @elseif($setting->type === 'boolean')
                                                <div class="flex items-center">
                                                    <input type="checkbox" name="{{ $setting->key }}" id="{{ $setting->key }}" 
                                                           value="1" {{ $setting->value ? 'checked' : '' }}
                                                           class="w-4 h-4 text-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-600 bg-gray-100 border-gray-300 rounded focus:ring-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-500 focus:ring-2">
                                                    <label for="{{ $setting->key }}" class="ml-2 text-sm text-gray-700">
                                                        Activer {{ strtolower($setting->label) }}
                                                    </label>
                                                </div>
                                            @else
                                                <input type="{{ \App\Helpers\SettingsHelper::getInputType($setting->type) }}" 
                                                       name="{{ $setting->key }}" 
                                                       id="{{ $setting->key }}" 
                                                       value="{{ $setting->value }}" 
                                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-{{ \App\Helpers\SettingsHelper::getGroupColor($groupKey) }}-500 focus:border-transparent transition-all duration-200"
                                                       placeholder="{{ $setting->description }}">
                                            @endif
                                            
                                            @if($setting->description)
                                                <p class="text-xs text-gray-500 mt-1">{{ $setting->description }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-cog text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500">Aucun paramètre configuré pour ce groupe</p>
                                </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        // Navigation entre les groupes
        function showGroup(groupKey) {
            // Masquer tous les groupes
            document.querySelectorAll('.group-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Afficher le groupe sélectionné
            document.getElementById('group-' + groupKey).classList.remove('hidden');
            
            // Mettre à jour les onglets
            document.querySelectorAll('.group-tab').forEach(tab => {
                tab.classList.remove('bg-[#7a6b5f]', 'text-white');
                tab.classList.add('bg-gray-100', 'text-gray-700');
            });
            
            // Activer l'onglet sélectionné
            document.querySelector(`[data-group="${groupKey}"]`).classList.remove('bg-gray-100', 'text-gray-700');
            document.querySelector(`[data-group="${groupKey}"]`).classList.add('bg-[#7a6b5f]', 'text-white');
        }

        // Prévisualisation d'image
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById(previewId);
                    if (preview) {
                        preview.src = e.target.result;
                    } else {
                        // Créer un nouveau preview si il n'existe pas
                        const container = input.closest('.setting-item');
                        const newPreview = document.createElement('div');
                        newPreview.className = 'flex items-center justify-center p-4 bg-gray-50 rounded-lg mt-3';
                        newPreview.innerHTML = `<img id="${previewId}" src="${e.target.result}" alt="Preview" class="h-16 object-contain">`;
                        container.appendChild(newPreview);
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Auto-save avec debounce
        let saveTimeout;
        document.querySelectorAll('input, textarea, select').forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(() => {
                    const form = this.closest('form');
                    if (form) {
                        form.submit();
                    }
                }, 2000); // Sauvegarde automatique après 2 secondes d'inactivité
            });
        });
    </script>
</x-layouts.admin>

