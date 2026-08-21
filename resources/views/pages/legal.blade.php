@extends('layouts.app')

@section('title', 'Mentions légales')
@section('meta_description', 'Mentions légales de ' . $siteName)

@section('content')
<section class="py-16 md:py-24" style="background-color: var(--color-bg-alt);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
            <h1 class="text-3xl md:text-4xl font-bold mb-8" style="color: var(--color-primary); font-family: var(--font-heading);">
                Mentions légales
            </h1>

            <div class="prose max-w-none text-gray-600">
                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">1. Éditeur du site</h2>
                <p>
                    Le site <strong>{{ $siteName }}</strong> est édité par :<br>
                    <strong>{{ $siteLegal['company_name'] }}</strong><br>
                    RCCM : {{ $siteLegal['rc'] }}<br>
                    IFU : {{ $siteLegal['ifu'] }}<br>
                    Capital social : {{ $siteLegal['capital'] }}<br>
                    Siège social : {{ $siteContact['address'] }}
                </p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">2. Directeur de publication</h2>
                <p>Le directeur de publication est le représentant légal de {{ $siteLegal['company_name'] }}.</p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">3. Hébergement</h2>
                <p>
                    Le site est hébergé par :<br>
                    [Nom de l'hébergeur]<br>
                    [Adresse de l'hébergeur]<br>
                    [Contact de l'hébergeur]
                </p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">4. Propriété intellectuelle</h2>
                <p>
                    L'ensemble du contenu de ce site (textes, images, vidéos, logos, etc.) est la propriété exclusive 
                    de {{ $siteLegal['company_name'] }} ou de ses partenaires. Toute reproduction, représentation, 
                    modification, publication, adaptation de tout ou partie des éléments du site, quel que soit le moyen 
                    ou le procédé utilisé, est interdite, sauf autorisation écrite préalable.
                </p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">5. Contact</h2>
                <p>
                    Pour toute question relative aux mentions légales, vous pouvez nous contacter :<br>
                    Email : <a href="mailto:{{ $siteContact['email'] }}" class="text-[var(--color-primary)]">{{ $siteContact['email'] }}</a><br>
                    Téléphone : {{ $siteContact['phone'] }}
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
