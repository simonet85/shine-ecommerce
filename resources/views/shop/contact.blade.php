<x-layouts.app>
    <!-- Hero Section -->
    <div class="bg-[#7a6b5f] py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-white mb-4">Contactez-nous</h1>
                <p class="text-xl text-white opacity-90">Nous sommes là pour vous aider et répondre à toutes vos questions</p>
            </div>
        </div>
    </div>

    <!-- Contact Form Section -->
    <div class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 
            gap-10">
                <!-- Contact Information -->
                <div>
                    <h2 class="text-3xl font-bold text-[#7a6b5f] mb-8">Informations de contact</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 h-12 w-12 bg-[#7a6b5f] bg-opacity-20 rounded-xl flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-[#7a6b5f] text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Adresse</h3>
                                <p class="text-gray-600">123 Avenue des Cosmétiques<br>Abidjan, Côte d'Ivoire</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 h-12 w-12 bg-[#7a6b5f] bg-opacity-20 rounded-xl flex items-center justify-center">
                                <i class="fas fa-phone text-[#7a6b5f] text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Téléphone</h3>
                                <p class="text-gray-600">+225 27 22 49 00 00</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 h-12 w-12 bg-[#7a6b5f] bg-opacity-20 rounded-xl flex items-center justify-center">
                                <i class="fas fa-envelope text-[#7a6b5f] text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Email</h3>
                                <p class="text-gray-600">contact@arvea-ci.com</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 h-12 w-12 bg-[#7a6b5f] bg-opacity-20 rounded-xl flex items-center justify-center">
                                <i class="fas fa-clock text-[#7a6b5f] text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Horaires d'ouverture</h3>
                                <p class="text-gray-600">Lundi - Vendredi : 8h00 - 18h00<br>Samedi : 9h00 - 16h00</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-[#7a6b5f] mb-6">Envoyez-nous un message</h2>
                    
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2 text-green-600"></i>
                                <span class="font-medium">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                   placeholder="+225 0701234567"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Sujet *</label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                   placeholder="Votre sujet..."
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                            <textarea name="message" id="message" rows="6" required
                                      placeholder="Votre message..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-[#7a6b5f] text-white py-3 px-6 rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200 font-medium">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-[#7a6b5f] mb-4">Notre localisation</h2>
                <p class="text-gray-600">Venez nous rendre visite dans notre boutique</p>
            </div>
            
            <div class="bg-gray-200 rounded-xl h-96 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-map text-6xl text-gray-400 mb-4"></i>
                    <p class="text-gray-500">Carte interactive à intégrer</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

