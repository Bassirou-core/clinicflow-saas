<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Un mot de passe choisi par l'administrateur doit être remplacé avant d'aller plus loin
class ChangerMotDePasseProvisoire
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->mot_de_passe_provisoire && ! $request->routeIs('motdepasse.*', 'logout')) {
            return redirect()->route('motdepasse.edit')
                ->withErrors(['actuel' => 'Remplacez d’abord le mot de passe provisoire par le vôtre.']);
        }

        return $next($request);
    }
}
