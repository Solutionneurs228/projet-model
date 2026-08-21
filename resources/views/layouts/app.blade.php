<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    <title>@yield('title', $siteName){{ config('site.seo.title_suffix') }}</title>
    <meta name="description" content="@yield('meta_description', $site['description'])">
    <meta name="keywords" content="{{ $site['keywords'] }}">
    <meta name="author" content="{{ $site['author'] }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('meta_description', $site['description'])">
    <meta property="og:image" content="{{ asset($site['seo']['og_image']) }}">
    <meta property="og:type" content="website">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset($site['favicon']) }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $site['fonts']['google_fonts_url'] }}" rel="stylesheet">

    {{-- Styles --}}
    <style>
        :root {
            --color-primary: {{ $siteTheme['primary'] }};
            --color-primary-dark: {{ $siteTheme['primary_dark'] }};
            --color-accent: {{ $siteTheme['accent'] }};
            --color-text: {{ $siteTheme['text'] }};
            --color-text-light: {{ $siteTheme['text_light'] }};
            --color-bg: {{ $siteTheme['bg'] }};
            --color-bg-alt: {{ $siteTheme['bg_alt'] }};
            --color-footer-bg: {{ $siteTheme['footer_bg'] }};
            --color-footer-text: {{ $siteTheme['footer_text'] }};
            --font-heading: '{{ $site['fonts']['heading'] }}', sans-serif;
            --font-body: '{{ $site['fonts']['body'] }}', sans-serif;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/site-template.css') }}">

    @stack('styles')

    {{-- Google Analytics (si configuré) --}}
    @if(!empty($site['seo']['google_analytics']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $site['seo']['google_analytics'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $site['seo']['google_analytics'] }}');
    </script>
    @endif
</head>
<body class="font-body antialiased bg-[var(--color-bg)] text-[var(--color-text)]">

    {{-- Navigation --}}
    @include('partials.navbar')

    {{-- Flash Messages --}}
    @include('partials.flash-messages')

    {{-- Contenu principal --}}
    <main>
        @yield('content')
    </main>

    {{-- Bouton WhatsApp flottant --}}
    @if(!empty($siteContact['whatsapp']))
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteContact['whatsapp']) }}" 
       target="_blank"
       class="fixed bottom-6 right-6 z-50 bg-green-500 hover:bg-green-600 text-white rounded-full p-4 shadow-lg transition-all hover:scale-110"
       aria-label="Contacter sur WhatsApp">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>
    @endif

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Scripts --}}
    <script src="{{ asset('js/site-template.js') }}"></script>
    @stack('scripts')
</body>
</html>
