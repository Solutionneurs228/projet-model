@extends('layouts.app')

@section('title', 'Contact')
@section('meta_description', 'Contactez ' . $siteName . ' par téléphone, email ou via notre formulaire.')

@section('content')
<section class="py-16 md:py-24" style="background-color: var(--color-bg-alt);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold mb-6" style="color: var(--color-primary); font-family: var(--font-heading);">
                Contactez-nous
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Nous sommes à votre disposition pour répondre à toutes vos questions. 
                N'hésitez pas à nous contacter par téléphone, WhatsApp ou via le formulaire ci-dessous.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            {{-- Informations de contact --}}
            <div>
                <h2 class="text-2xl font-bold mb-8" style="color: var(--color-primary); font-family: var(--font-heading);">
                    Nos coordonnées
                </h2>

                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 text-white" style="background-color: var(--color-primary);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Téléphone</h3>
                            <a href="tel:{{ preg_replace('/\s/', '', $siteContact['phone']) }}" class="text-gray-600 hover:text-[var(--color-primary)] transition-colors">
                                {{ $siteContact['phone'] }}
                            </a>
                        </div>
                    </div>

                    @if(!empty($siteContact['whatsapp']))
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 text-white bg-green-500">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">WhatsApp</h3>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteContact['whatsapp']) }}" target="_blank" 
                               class="text-gray-600 hover:text-green-600 transition-colors">
                                {{ $siteContact['whatsapp'] }}
                            </a>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 text-white" style="background-color: var(--color-primary);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Email</h3>
                            <a href="mailto:{{ $siteContact['email'] }}" class="text-gray-600 hover:text-[var(--color-primary)] transition-colors">
                                {{ $siteContact['email'] }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 text-white" style="background-color: var(--color-primary);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Adresse</h3>
                            <p class="text-gray-600">{{ $siteContact['address'] }}</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 text-white" style="background-color: var(--color-primary);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">Horaires</h3>
                            <p class="text-gray-600">{{ $siteContact['hours'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Carte Google Maps --}}
                @if(!empty($siteContact['google_maps']))
                <div class="mt-8 rounded-xl overflow-hidden shadow-lg">
                    <iframe src="{{ $siteContact['google_maps'] }}" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                @endif
            </div>

            {{-- Formulaire --}}
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6" style="color: var(--color-primary); font-family: var(--font-heading);">
                    Envoyez-nous un message
                </h2>

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-[var(--color-primary)] focus:ring-2 focus:ring-[var(--color-primary)]/20 outline-none transition-all">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-[var(--color-primary)] focus:ring-2 focus:ring-[var(--color-primary)]/20 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-[var(--color-primary)] focus:ring-2 focus:ring-[var(--color-primary)]/20 outline-none transition-all">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Objet *</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject', request('subject')) }}" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-[var(--color-primary)] focus:ring-2 focus:ring-[var(--color-primary)]/20 outline-none transition-all">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-[var(--color-primary)] focus:ring-2 focus:ring-[var(--color-primary)]/20 outline-none transition-all resize-none">{{ old('message') }}</textarea>
                    </div>

                    <div class="flex items-start">
                        <input type="checkbox" id="privacy" name="privacy" value="1" {{ old('privacy') ? 'checked' : '' }} required
                               class="mt-1 w-4 h-4 text-[var(--color-primary)] border-gray-300 rounded focus:ring-[var(--color-primary)]">
                        <label for="privacy" class="ml-2 text-sm text-gray-600">
                            J'accepte que mes données soient traitées conformément à la 
                            <a href="{{ route('privacy') }}" class="underline hover:text-[var(--color-primary)]">politique de confidentialité</a>.
                        </label>
                    </div>

                    <button type="submit" 
                            class="w-full py-4 rounded-lg font-semibold text-white transition-all hover:shadow-lg hover:opacity-90"
                            style="background-color: var(--color-primary);">
                        Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
