<nav class="bg-white shadow-md sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    @if(file_exists(public_path($site['logo'])))
                        <img src="{{ asset($site['logo']) }}" alt="{{ $siteName }}" class="h-10 w-auto">
                    @else
                        <div class="h-10 w-10 rounded-lg flex items-center justify-center text-white font-bold text-xl" style="background-color: var(--color-primary);">
                            {{ substr($siteName, 0, 1) }}
                        </div>
                    @endif
                    <span class="text-xl font-bold" style="color: var(--color-primary); font-family: var(--font-heading);">
                        {{ $siteName }}
                    </span>
                </a>
            </div>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center space-x-8">
                @foreach($siteNav as $item)
                    <a href="{{ route($item['route']) }}" 
                       class="nav-link text-gray-700 hover:text-[var(--color-primary)] font-medium transition-colors {{ request()->routeIs($item['route']) ? 'text-[var(--color-primary)] border-b-2 border-[var(--color-primary)]' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

                {{-- CTA Button --}}
                <a href="{{ route('contact') }}" 
                   class="px-5 py-2 rounded-lg text-white font-medium transition-all hover:opacity-90 hover:shadow-lg"
                   style="background-color: var(--color-primary);">
                    Nous contacter
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <div class="flex items-center md:hidden">
                <button id="mobile-menu-btn" class="text-gray-700 hover:text-[var(--color-primary)] focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 pt-2 pb-4 space-y-1">
            @foreach($siteNav as $item)
                <a href="{{ route($item['route']) }}" 
                   class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs($item['route']) ? 'text-[var(--color-primary)] bg-gray-50' : 'text-gray-700 hover:text-[var(--color-primary)] hover:bg-gray-50' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('contact') }}" 
               class="block px-3 py-2 mt-4 rounded-lg text-white text-center font-medium"
               style="background-color: var(--color-primary);">
                Nous contacter
            </a>
        </div>
    </div>
</nav>
