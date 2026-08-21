<footer style="background-color: var(--color-footer-bg); color: var(--color-footer-text);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Colonne 1: À propos --}}
            <div>
                <h3 class="text-lg font-bold mb-4" style="font-family: var(--font-heading);">{{ $siteName }}</h3>
                <p class="text-sm opacity-80 mb-4">{{ $site['slogan'] }}</p>
                <div class="flex space-x-4">
                    @foreach(['facebook', 'twitter', 'linkedin', 'instagram', 'youtube'] as $network)
                        @if(!empty($siteSocial[$network]))
                            <a href="{{ $siteSocial[$network] }}" target="_blank" class="opacity-70 hover:opacity-100 transition-opacity">
                                <span class="sr-only">{{ ucfirst($network) }}</span>
                                <x-social-icon :network="$network" />
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Colonne 2: Navigation --}}
            <div>
                <h3 class="text-lg font-bold mb-4" style="font-family: var(--font-heading);">Navigation</h3>
                <ul class="space-y-2">
                    @foreach($siteNav as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="text-sm opacity-80 hover:opacity-100 transition-opacity">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Colonne 3: Contact --}}
            <div>
                <h3 class="text-lg font-bold mb-4" style="font-family: var(--font-heading);">Contact</h3>
                <ul class="space-y-2 text-sm opacity-80">
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $siteContact['phone'] }}</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $siteContact['email'] }}</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $siteContact['address'] }}</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $siteContact['hours'] }}</span>
                    </li>
                </ul>
            </div>

            {{-- Colonne 4: Newsletter (optionnel) --}}
            @if($siteFeatures['newsletter'])
            <div>
                <h3 class="text-lg font-bold mb-4" style="font-family: var(--font-heading);">Newsletter</h3>
                <p class="text-sm opacity-80 mb-3">Restez informé de nos actualités.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex">
                    @csrf
                    <input type="email" name="email" placeholder="Votre email" required
                           class="flex-1 px-3 py-2 rounded-l-lg text-gray-900 text-sm focus:outline-none">
                    <button type="submit" class="px-4 py-2 rounded-r-lg text-sm font-medium text-white" style="background-color: var(--color-primary);">
                        OK
                    </button>
                </form>
            </div>
            @else
            <div>
                <h3 class="text-lg font-bold mb-4" style="font-family: var(--font-heading);">Horaires</h3>
                <p class="text-sm opacity-80">{{ $siteContact['hours'] }}</p>
            </div>
            @endif
        </div>

        {{-- Barre inférieure --}}
        <div class="border-t border-white/20 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center text-sm opacity-70">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. Tous droits réservés.</p>
            <div class="flex space-x-4 mt-4 md:mt-0">
                <a href="{{ route('legal') }}" class="hover:opacity-100 transition-opacity">Mentions légales</a>
                <a href="{{ route('privacy') }}" class="hover:opacity-100 transition-opacity">Politique de confidentialité</a>
            </div>
        </div>
    </div>
</footer>
