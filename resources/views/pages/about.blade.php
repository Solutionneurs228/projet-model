@extends('layouts.app')

@section('title', 'À propos')
@section('meta_description', 'Découvrez ' . $siteName . ' et notre mission.')

@section('content')
{{-- Hero --}}
<section class="py-16 md:py-24" style="background-color: var(--color-bg-alt);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold mb-6" style="color: var(--color-primary); font-family: var(--font-heading);">
                À propos de nous
            </h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                {{ $siteName }} est une entreprise engagée dans l'excellence et la satisfaction client. 
                Découvrez notre histoire, nos valeurs et notre vision.
            </p>
        </div>

        {{-- Mission & Vision --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-2xl font-bold mb-4" style="color: var(--color-primary); font-family: var(--font-heading);">Notre Mission</h2>
                <p class="text-gray-600 mb-4">
                    Fournir des solutions de qualité supérieure qui répondent aux besoins spécifiques de nos clients, 
                    tout en respectant les délais et les budgets impartis.
                </p>
                <ul class="space-y-2">
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Excellence opérationnelle
                    </li>
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Innovation continue
                    </li>
                    <li class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Satisfaction client garantie
                    </li>
                </ul>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h2 class="text-2xl font-bold mb-4" style="color: var(--color-primary); font-family: var(--font-heading);">Notre Vision</h2>
                <p class="text-gray-600">
                    Devenir le partenaire de référence dans notre domaine d'activité, reconnu pour notre 
                    professionnalisme, notre intégrité et notre capacité à innover pour mieux servir.
                </p>
            </div>
        </div>

        {{-- Valeurs --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach([
                ['title' => 'Intégrité', 'desc' => 'Nous agissons avec honnêteté et transparence dans toutes nos relations.'],
                ['title' => 'Excellence', 'desc' => 'Nous visons l'excellence dans chaque aspect de notre travail.'],
                ['title' => 'Innovation', 'desc' => 'Nous recherchons constamment de nouvelles solutions pour nos clients.'],
                ['title' => 'Engagement', 'desc' => 'Nous nous engageons pleinement dans la réussite de chaque projet.']
            ] as $value)
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition-shadow text-center">
                    <h3 class="text-lg font-bold mb-2" style="color: var(--color-primary);">{{ $value['title'] }}</h3>
                    <p class="text-sm text-gray-600">{{ $value['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Équipe (optionnel) --}}
@if($siteFeatures['team'])
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4" style="color: var(--color-primary); font-family: var(--font-heading);">Notre Équipe</h2>
            <p class="text-gray-600">Des professionnels passionnés à votre service.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['name' => 'Nom du Dirigeant', 'role' => 'Directeur Général', 'image' => '/images/team-1.jpg'],
                ['name' => 'Nom du Collaborateur', 'role' => 'Responsable Commercial', 'image' => '/images/team-2.jpg'],
                ['name' => 'Nom de la Collaboratrice', 'role' => 'Responsable Technique', 'image' => '/images/team-3.jpg'],
            ] as $member)
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden bg-gray-200">
                        @if(file_exists(public_path($member['image'])))
                            <img src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-3xl font-bold">
                                {{ substr($member['name'], 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold">{{ $member['name'] }}</h3>
                    <p class="text-sm" style="color: var(--color-primary);">{{ $member['role'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
