@extends('layouts.app')

@section('title', 'Accueil')
@section('meta_description', $site['description'])

@section('content')
{{-- Hero Section --}}
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"/>
        </svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6" style="font-family: var(--font-heading);">
                {{ $siteName }}
            </h1>
            <p class="text-xl md:text-2xl text-white/90 mb-8 max-w-3xl mx-auto">
                {{ $site['slogan'] }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('services') }}" 
                   class="px-8 py-4 rounded-lg font-semibold text-lg transition-all hover:shadow-xl hover:scale-105"
                   style="background-color: var(--color-accent); color: white;">
                    Découvrir nos services
                </a>
                <a href="{{ route('contact') }}" 
                   class="px-8 py-4 rounded-lg font-semibold text-lg border-2 border-white text-white hover:bg-white hover:text-[var(--color-primary)] transition-all">
                    Nous contacter
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Features / Aperçu --}}
<section class="py-16 md:py-24" style="background-color: var(--color-bg-alt);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4" style="color: var(--color-primary); font-family: var(--font-heading);">
                Pourquoi nous choisir ?
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Nous mettons notre expertise au service de votre réussite avec des solutions adaptées à vos besoins.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow text-center">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center text-white text-2xl" style="background-color: var(--color-primary);">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3" style="font-family: var(--font-heading);">Expertise</h3>
                <p class="text-gray-600">Des années d'expérience dans notre domaine pour vous garantir un service de qualité.</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow text-center">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center text-white text-2xl" style="background-color: var(--color-accent);">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3" style="font-family: var(--font-heading);">Réactivité</h3>
                <p class="text-gray-600">Une équipe disponible et réactive pour répondre à vos besoins dans les meilleurs délais.</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow text-center">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center text-white text-2xl" style="background-color: var(--color-primary-dark);">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3" style="font-family: var(--font-heading);">Accompagnement</h3>
                <p class="text-gray-600">Un suivi personnalisé tout au long de votre projet pour garantir votre satisfaction.</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6" style="color: var(--color-primary); font-family: var(--font-heading);">
            Prêt à démarrer votre projet ?
        </h2>
        <p class="text-lg text-gray-600 mb-8">
            Contactez-nous dès maintenant pour discuter de vos besoins et obtenir un devis personnalisé.
        </p>
        <a href="{{ route('contact') }}" 
           class="inline-block px-8 py-4 rounded-lg font-semibold text-lg text-white transition-all hover:shadow-xl hover:scale-105"
           style="background-color: var(--color-primary);">
            Demander un devis gratuit
        </a>
    </div>
</section>
@endsection
