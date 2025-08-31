<x-layouts.app>
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center">
                <h1 class="section-title">{{ $page->hero_title ?? 'À Propos d\'Arvéa' }}</h1>
                <p class="section-subtitle">
                    {{ $page->hero_subtitle ?? 'Découvrez l\'histoire et la philosophie qui ont donné naissance à Arvéa Nature' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    @if($page && $page->sections->where('type', 'story')->first() && $page->sections->where('type', 'story')->first()->active)
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-serif font-bold text-[#7a6b5f] mb-6">
                        {{ $page->sections->where('type', 'story')->first()->title }}
                    </h2>
                    <div class="text-lg text-gray-700 mb-6 leading-relaxed">
                        {!! nl2br(e($page->sections->where('type', 'story')->first()->content)) !!}
                    </div>
                </div>
                <div class="relative">
                    @if($page->sections->where('type', 'story')->first()->image)
                        <img src="{{ asset('storage/' . $page->sections->where('type', 'story')->first()->image) }}" 
                             alt="Notre Histoire" class="rounded-2xl shadow-lg">
                    @else
                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Notre Histoire" class="rounded-2xl shadow-lg">
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Values Section -->
    @if($page && $page->sections->where('type', 'values')->first() && $page->sections->where('type', 'values')->first()->active)
    <section class="py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center mb-16">
                <h2 class="section-title">{{ $page->sections->where('type', 'values')->first()->title }}</h2>
                <p class="section-subtitle">
                    {{ $page->sections->where('type', 'values')->first()->content }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($page->sections->where('type', 'values')->first()->cards as $card)
                <div class="card p-8 text-center">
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

    <!-- Team Section -->
    @if($page && $page->sections->where('type', 'team')->first() && $page->sections->where('type', 'team')->first()->active && $teamMembers->count() > 0)
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="text-center mb-16">
                <h2 class="section-title">{{ $page->sections->where('type', 'team')->first()->title }}</h2>
                <p class="section-subtitle">
                    {{ $page->sections->where('type', 'team')->first()->content }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($teamMembers as $member)
                <div class="card p-6 text-center">
                    <img src="{{ $member->photo ? asset('storage/' . $member->photo) : 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' }}" 
                         alt="{{ $member->name }}" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-[#7a6b5f] mb-2">{{ $member->name }}</h3>
                    <p class="text-sm text-gray-600 mb-4">{{ $member->position }}</p>
                    <p class="text-gray-700 text-sm">
                        {{ $member->description }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    @if($page && $page->sections->where('type', 'adventure')->first() && $page->sections->where('type', 'adventure')->first()->active)
    <section class="py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center max-w-3xl mx-auto">
                <h2 class="text-3xl font-serif font-bold text-[#7a6b5f] mb-6">
                    {{ $page->sections->where('type', 'adventure')->first()->title }}
                </h2>
                <p class="text-lg text-gray-700 mb-8">
                    {{ $page->sections->where('type', 'adventure')->first()->content }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('shop.index') }}" class="btn btn-primary text-lg px-8 py-4">
                        Découvrir nos produits
                    </a>
                    <a href="{{ route('shop.contact') }}" class="btn btn-secondary text-lg px-8 py-4">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif
</x-layouts.app>
