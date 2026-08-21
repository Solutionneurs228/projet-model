<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Routes du site template
|--------------------------------------------------------------------------
| Ces routes constituent la base de tout site vitrine.
| Pour un nouveau projet, modifiez les vues et le contenu,
| mais conservez cette structure de routing.
|
*/

// Page d'accueil
Route::get('/', [PageController::class, 'home'])->name('home');

// Pages statiques
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Formulaire de contact
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');

// Pages légales (obligatoires)
Route::get('/mentions-legales', [PageController::class, 'legal'])->name('legal');
Route::get('/politique-de-confidentialite', [PageController::class, 'privacy'])->name('privacy');

// Route newsletter (si activée)
if (config('site.features.newsletter')) {
    Route::post('/newsletter/subscribe', function() {
        // Implémenter la logique newsletter ici
        return redirect()->back()->with('success', 'Vous êtes inscrit à la newsletter !');
    })->name('newsletter.subscribe');
}

// Sitemap (optionnel, bon pour le SEO)
Route::get('/sitemap.xml', function() {
    $routes = [
        ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
        ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ['loc' => route('services'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ['loc' => route('contact'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ['loc' => route('legal'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ['loc' => route('privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ];

    return response()->view('sitemap', compact('routes'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
