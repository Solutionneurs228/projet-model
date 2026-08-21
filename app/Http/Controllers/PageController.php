<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class PageController extends Controller
{
    /**
     * Page d'accueil
     */
    public function home()
    {
        return view('pages.home', [
            'title' => 'Accueil',
            'meta_description' => config('site.description'),
        ]);
    }

    /**
     * Page À propos
     */
    public function about()
    {
        return view('pages.about', [
            'title' => 'À propos',
            'meta_description' => 'Découvrez ' . config('site.name') . ' et notre mission.',
        ]);
    }

    /**
     * Page Services
     */
    public function services()
    {
        // Services configurables - modifiez ce tableau selon le projet
        $services = [
            [
                'icon' => 'briefcase',
                'title' => 'Service Principal',
                'description' => 'Description de votre service principal. Modifiez ce contenu dans le contrôleur.',
                'image' => '/images/service-1.jpg',
            ],
            [
                'icon' => 'users',
                'title' => 'Service Secondaire',
                'description' => 'Description de votre service secondaire.',
                'image' => '/images/service-2.jpg',
            ],
            [
                'icon' => 'chart-bar',
                'title' => 'Service Tertiaire',
                'description' => 'Description de votre troisième service.',
                'image' => '/images/service-3.jpg',
            ],
        ];

        return view('pages.services', [
            'title' => 'Nos Services',
            'services' => $services,
        ]);
    }

    /**
     * Page Contact (GET)
     */
    public function contact()
    {
        return view('pages.contact', [
            'title' => 'Contact',
        ]);
    }

    /**
     * Traitement du formulaire de contact (POST)
     */
    public function contactSubmit(ContactRequest $request)
    {
        // Envoi de l'email
        try {
            Mail::to(config('site.contact.email'))->send(new ContactMail($request->validated()));

            return redirect()->route('contact')
                ->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
        } catch (\Exception $e) {
            return redirect()->route('contact')
                ->with('error', 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer ou nous contacter directement par téléphone.')
                ->withInput();
        }
    }

    /**
     * Page Mentions légales
     */
    public function legal()
    {
        return view('pages.legal', [
            'title' => 'Mentions légales',
        ]);
    }

    /**
     * Page Politique de confidentialité
     */
    public function privacy()
    {
        return view('pages.privacy', [
            'title' => 'Politique de confidentialité',
        ]);
    }
}
