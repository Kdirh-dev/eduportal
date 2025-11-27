<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Page d'accueil
     */
    public function index()
    {
        return view('home.index');
    }

    /**
     * Page À propos
     */
    public function about()
    {
        return view('home.about');
    }

    /**
     * Page Contact
     */
    public function contact()
    {
        return view('home.contact');
    }

    /**
     * Traitement du formulaire de contact
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // Pour l'instant, on redirige avec un message de succès
        // Plus tard, on pourra intégrer l'envoi d'email
        return redirect()->route('contact')
            ->with('success', 'Votre message a été envoyé avec succès! Nous vous répondrons sous peu.');
    }
}
