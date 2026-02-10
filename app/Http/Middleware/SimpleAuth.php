<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SimpleAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est authentifié via la session
        if (!$request->session()->has('authenticated') || 
            !$request->session()->get('authenticated')) {
            
            // Rediriger vers la page de login
            return redirect()->route('login')->withErrors([
                'message' => 'Veuillez vous connecter pour accéder à cette page.'
            ]);
        }
        
        // Partager les données utilisateur avec toutes les vues
        view()->share('current_user', [
            'email' => $request->session()->get('user_email', 'Utilisateur'),
            'name' => $request->session()->get('user_name', 'Invité'),
        ]);
        
        return $next($request);
    }
}