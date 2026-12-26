<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntetesDeSecurite
{
    public function handle(Request $request, Closure $next)
    {
        $reponse = $next($request);

        $reponse->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $reponse->headers->set('X-Content-Type-Options', 'nosniff');
        // Les adresses secrètes (urgence, salle, ordonnance) ne fuient pas vers d'autres sites
        $reponse->headers->set('Referrer-Policy', 'same-origin');

        // Après déconnexion, le bouton « retour » ne doit pas réafficher un dossier médical
        if (Auth::check() || $request->is('urgence/*', 'ordonnance/verifier/*', 'reinitialiser/*')) {
            $reponse->headers->set('Cache-Control', 'no-store, private');
            $reponse->headers->set('X-Robots-Tag', 'noindex');
        }

        return $reponse;
    }
}
