<?php

/**
 * Configuration centralisée du site
 * 
 * TOUTES les variables personnalisables d'un site à l'autre
 * sont définies ici. Pour un nouveau projet, modifiez ce fichier
 * ou utilisez les variables d'environnement (.env).
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Identité du site
    |--------------------------------------------------------------------------
    */
    'name' => env('SITE_NAME', 'Mon Site Web'),
    'slogan' => env('SITE_SLOGAN', 'Votre slogan ici'),
    'description' => env('SITE_DESCRIPTION', 'Description SEO par défaut du site'),
    'keywords' => env('SITE_KEYWORDS', 'site, web, entreprise'),
    'author' => env('SITE_AUTHOR', 'Mon Entreprise'),
    'logo' => env('SITE_LOGO', '/images/logo.svg'),
    'favicon' => env('SITE_FAVICON', '/images/favicon.ico'),

    /*
    |--------------------------------------------------------------------------
    | Contact & Localisation
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'phone' => env('SITE_PHONE', '+228 00 00 00 00'),
        'whatsapp' => env('SITE_WHATSAPP', '+22800000000'),
        'email' => env('SITE_EMAIL', 'contact@example.com'),
        'address' => env('SITE_ADDRESS', 'Lomé, Togo'),
        'google_maps' => env('SITE_GOOGLE_MAPS', 'https://maps.google.com'),
        'hours' => env('SITE_HOURS', 'Lun - Ven: 8h - 18h'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Réseaux sociaux
    |--------------------------------------------------------------------------
    */
    'social' => [
        'facebook' => env('SITE_FACEBOOK', 'https://facebook.com'),
        'twitter' => env('SITE_TWITTER', 'https://twitter.com'),
        'linkedin' => env('SITE_LINKEDIN', 'https://linkedin.com'),
        'instagram' => env('SITE_INSTAGRAM', 'https://instagram.com'),
        'youtube' => env('SITE_YOUTUBE', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Thème & Couleurs
    |--------------------------------------------------------------------------
    | Définissez ici la palette de couleurs du site.
    | Ces valeurs sont injectées dans les variables CSS.
    */
    'theme' => [
        'primary' => env('SITE_COLOR_PRIMARY', '#0A5EA8'),
        'primary_dark' => env('SITE_COLOR_PRIMARY_DARK', '#073B6B'),
        'accent' => env('SITE_COLOR_ACCENT', '#F59E0B'),
        'text' => env('SITE_COLOR_TEXT', '#1F2937'),
        'text_light' => env('SITE_COLOR_TEXT_LIGHT', '#6B7280'),
        'bg' => env('SITE_COLOR_BG', '#FFFFFF'),
        'bg_alt' => env('SITE_COLOR_BG_ALT', '#F5F7FA'),
        'footer_bg' => env('SITE_COLOR_FOOTER_BG', '#1F2937'),
        'footer_text' => env('SITE_COLOR_FOOTER_TEXT', '#FFFFFF'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Typographie
    |--------------------------------------------------------------------------
    */
    'fonts' => [
        'heading' => env('SITE_FONT_HEADING', 'Inter'),
        'body' => env('SITE_FONT_BODY', 'Inter'),
        'google_fonts_url' => env('SITE_GOOGLE_FONTS', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    | Menu principal. Ajoutez/modifiez les items ici.
    */
    'navigation' => [
        ['label' => 'Accueil', 'route' => 'home', 'icon' => 'home'],
        ['label' => 'À propos', 'route' => 'about', 'icon' => 'info'],
        ['label' => 'Services', 'route' => 'services', 'icon' => 'briefcase'],
        ['label' => 'Contact', 'route' => 'contact', 'icon' => 'mail'],
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO & Analytics
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'title_suffix' => env('SITE_TITLE_SUFFIX', ' | Mon Site'),
        'og_image' => env('SITE_OG_IMAGE', '/images/og-default.jpg'),
        'google_analytics' => env('SITE_GA_ID', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Fonctionnalités activables
    |--------------------------------------------------------------------------
    | Activez/désactivez les modules selon le projet.
    */
    'features' => [
        'contact_form' => true,
        'newsletter' => false,
        'blog' => false,
        'testimonials' => true,
        'gallery' => false,
        'team' => true,
        'dark_mode' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Informations légales
    |--------------------------------------------------------------------------
    */
    'legal' => [
        'company_name' => env('SITE_LEGAL_NAME', 'Mon Entreprise SARL'),
        'rc' => env('SITE_RC', 'RCCM TG-LFW-2026'),
        'ifu' => env('SITE_IFU', '1234567890123'),
        'capital' => env('SITE_CAPITAL', '1 000 000 FCFA'),
    ],
];
