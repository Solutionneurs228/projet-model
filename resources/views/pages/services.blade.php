@extends('layouts.app')

@section('title', 'Nos Services')
@section('meta_description', 'Découvrez les services proposés par ' . $siteName)

@section('content')
<section class="py-16 md:py-24" style="background-color: var(--color-bg-alt);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold mb-6" style="color: var(--color-primary); font-family: var(--font-heading);">
                Nos Services
            </h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Nous proposons une gamme complète de services adaptés à vos besoins. 
                Chaque solution est personnalisée pour garantir votre satisfaction.
            </p>
        </div>

        {{-- Grille de services --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                    <div class="h-48 bg-gray-200 overflow-hidden">
                        @if(file_exists(public_path($service['image'])))
                            <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center" style="background-color: var(--color-primary); opacity: 0.1;">
                                <svg class="w-16 h-16" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3" style="color: var(--color-primary); font-family: var(--font-heading);">
                            {{ $service['title'] }}
                        </h3>
                        <p class="text-gray-600 mb-4">{{ $service['description'] }}</p>
                        <a href="{{ route('contact') }}?subject=Demande%20de%20devis%20-%20{{ urlencode($service['title']) }}" 
                           class="inline-flex items-center font-medium transition-colors" style="color: var(--color-accent);">
                            En savoir plus
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="mt-16 text-center">
            <p class="text-gray-600 mb-6">Vous ne trouvez pas ce que vous cherchez ? Contactez-nous pour une solution sur mesure.</p>
            <a href="{{ route('contact') }}" 
               class="inline-block px-8 py-4 rounded-lg font-semibold text-white transition-all hover:shadow-lg"
               style="background-color: var(--color-primary);">
                Demander un devis personnalisé
            </a>
        </div>
    </div>
</section>
@endsection
