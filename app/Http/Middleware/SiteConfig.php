<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SiteConfig
{
    /**
     * Injecte la configuration du site dans toutes les vues.
     * Cela permet d'accéder à config('site.*') directement dans Blade.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Partage les données de config avec toutes les vues
        view()->share('site', config('site'));
        view()->share('siteName', config('site.name'));
        view()->share('siteContact', config('site.contact'));
        view()->share('siteSocial', config('site.social'));
        view()->share('siteTheme', config('site.theme'));
        view()->share('siteNav', config('site.navigation'));
        view()->share('siteFeatures', config('site.features'));
        view()->share('siteLegal', config('site.legal'));

        return $next($request);
    }
}
