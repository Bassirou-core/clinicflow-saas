<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Un compte désactivé perd aussi sa session déjà ouverte
class DeconnecterCompteInactif
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->actif === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Ce compte a été désactivé.']);
        }

        return $next($request);
    }
}
