<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Traiter la connexion
     */
    public function login(Request $request)
    {
        // Récupérer les credentials depuis .env
        $validEmail = env('ADMIN_EMAIL', 'admin@gestpro.com');
        $validPassword = env('ADMIN_PASSWORD', 'gestpro123');

        // Valider les données
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Vérifier les credentials
        if ($request->email === $validEmail && $request->password === $validPassword) {
            // Créer une session manuellement
            $request->session()->put('authenticated', true);
            $request->session()->put('user_email', $validEmail);
            $request->session()->put('user_name', 'Administrateur');
            
            return redirect()->intended('/accueil');
        }

        // Si mauvais credentials
        return back()->withErrors([
            'email' => 'Les identifiants fournis sont incorrects.',
        ])->onlyInput('email');
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}