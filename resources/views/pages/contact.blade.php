<x-layouts.app>
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center">
                <h1 class="section-title">{{ $page->hero_title ?? 'Contactez-nous' }}</h1>
                <p class="section-subtitle">
                    {{ $page->hero_subtitle ?? 'Nous sommes là pour vous aider et répondre à toutes vos questions' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Info Section -->
    @if($page && $page->sections->where('type', 'info')->first() && $page->sections->where('type', 'info')->first()->active)
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="text-center mb-16">
                <h2 class="section-title">{{ $page->sections->where('type', 'info')->first()->title }}</h2>
                <p class="section-subtitle">
                    {{ $page->sections->where('type', 'info')->first()->content }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($page->sections->where('type', 'info')->first()->cards as $card)
                <div class="card p-6 text-center">
                    <div class="w-16 h-16 bg-[#7a6b5f] rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="{{ $card['icon'] }} text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">{{ $card['title'] }}</h3>
                    <p class="text-gray-600">
                        {{ $card['description'] }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Contact Form Section -->
    @if($page && $page->sections->where('type', 'form')->first() && $page->sections->where('type', 'form')->first()->active)
    <section class="py-20 bg-gradient-arvea" id="contact-form">
        <div class="container-arvea">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="section-title">{{ $page->sections->where('type', 'form')->first()->title }}</h2>
                    <p class="section-subtitle">
                        {{ $page->sections->where('type', 'form')->first()->content }}
                    </p>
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

                <div class="card p-8">
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Sujet *</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                            <textarea name="message" id="message" rows="6" required 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7a6b5f] focus:border-transparent">{{ old('message') }}</textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary text-lg px-8 py-4">
                                Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Map Section -->
    @if($page && $page->sections->where('type', 'map')->first() && $page->sections->where('type', 'map')->first()->active)
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="text-center mb-16">
                <h2 class="section-title">{{ $page->sections->where('type', 'map')->first()->title }}</h2>
                <p class="section-subtitle">
                    {{ $page->sections->where('type', 'map')->first()->content }}
                </p>
            </div>

            <div class="max-w-4xl mx-auto">
                <div class="card p-8">
                    <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916256937595!2d2.3522219!3d48.856614!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDjCsDUxJzIzLjgiTiAywrAyMScwOC4wIkU!5e0!3m2!1sfr!2sfr!4v1234567890"
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            class="w-full h-96 rounded-lg">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
</x-layouts.app>
