<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Dix échecs sur un même compte le bloquent un quart d'heure, même depuis plusieurs adresses
        $cle = 'connexion:' . Str::lower($credentials['email']);

        if (RateLimiter::tooManyAttempts($cle, 10)) {
            $minutes = (int) ceil(RateLimiter::availableIn($cle) / 60);

            return back()->withErrors(['email' => "Trop d'essais sur ce compte. Réessayez dans {$minutes} minute(s)."])->onlyInput('email');
        }

        // Un compte désactivé ne peut pas se connecter
        if (Auth::attempt([...$credentials, 'actif' => true])) {
            RateLimiter::clear($cle);
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        RateLimiter::hit($cle, 900);

        return back()->withErrors([
            'email' => 'Identifiants incorrects.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
