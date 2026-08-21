@extends('layouts.app')

@section('title', 'Politique de confidentialité')
@section('meta_description', 'Politique de confidentialité de ' . $siteName)

@section('content')
<section class="py-16 md:py-24" style="background-color: var(--color-bg-alt);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
            <h1 class="text-3xl md:text-4xl font-bold mb-8" style="color: var(--color-primary); font-family: var(--font-heading);">
                Politique de confidentialité
            </h1>

            <div class="prose max-w-none text-gray-600">
                <p class="mb-6">
                    {{ $siteLegal['company_name'] }} s'engage à protéger la vie privée des utilisateurs de son site web. 
                    Cette politique de confidentialité explique comment nous collectons, utilisons et protégeons vos données personnelles.
                </p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">1. Données collectées</h2>
                <p>Nous collectons les données suivantes lorsque vous utilisez notre formulaire de contact :</p>
                <ul class="list-disc list-inside ml-4 space-y-1">
                    <li>Nom et prénom</li>
                    <li>Adresse email</li>
                    <li>Numéro de téléphone (facultatif)</li>
                    <li>Contenu de votre message</li>
                </ul>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">2. Finalité de la collecte</h2>
                <p>Les données collectées sont utilisées uniquement pour :</p>
                <ul class="list-disc list-inside ml-4 space-y-1">
                    <li>Répondre à vos demandes et questions</li>
                    <li>Vous contacter concernant nos services si vous l'avez demandé</li>
                    <li>Améliorer nos services et notre site web</li>
                </ul>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">3. Conservation des données</h2>
                <p>
                    Vos données personnelles sont conservées pendant une durée de 3 ans à compter de votre dernier contact. 
                    Passé ce délai, elles seront supprimées de nos systèmes.
                </p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">4. Vos droits</h2>
                <p>Conformément à la loi, vous disposez des droits suivants :</p>
                <ul class="list-disc list-inside ml-4 space-y-1">
                    <li>Droit d'accès à vos données</li>
                    <li>Droit de rectification</li>
                    <li>Droit à l'effacement (droit à l'oubli)</li>
                    <li>Droit d'opposition au traitement</li>
                    <li>Droit à la portabilité des données</li>
                </ul>
                <p class="mt-4">
                    Pour exercer ces droits, contactez-nous à : <a href="mailto:{{ $siteContact['email'] }}" class="text-[var(--color-primary)]">{{ $siteContact['email'] }}</a>
                </p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">5. Sécurité</h2>
                <p>
                    Nous mettons en œuvre des mesures de sécurité techniques et organisationnelles pour protéger 
                    vos données contre tout accès non autorisé, modification, divulgation ou destruction.
                </p>

                <h2 class="text-xl font-bold mt-8 mb-4" style="color: var(--color-text);">6. Contact</h2>
                <p>
                    Pour toute question relative à cette politique de confidentialité :<br>
                    {{ $siteLegal['company_name'] }}<br>
                    Email : <a href="mailto:{{ $siteContact['email'] }}" class="text-[var(--color-primary)]">{{ $siteContact['email'] }}</a><br>
                    Adresse : {{ $siteContact['address'] }}
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
