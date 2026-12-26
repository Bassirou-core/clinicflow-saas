<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rules\Password as RegleMotDePasse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class MotDePasseController extends Controller
{
    public function edit()
    {
        return view('motdepasse.modifier');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'actuel' => 'required|current_password',
            'password' => ['required', 'string', 'confirmed', 'different:actuel', RegleMotDePasse::defaults()],
        ]);

        $request->user()->update(['password' => $data['password'], 'mot_de_passe_provisoire' => false]);
        // Ferme les sessions ouvertes ailleurs avec l'ancien mot de passe
        Auth::logoutOtherDevices($data['password']);

        return back()->with('success', 'Mot de passe modifié.');
    }

    public function demande()
    {
        return view('motdepasse.oublie');
    }

    public function envoyer(Request $request)
    {
        Password::sendResetLink($request->validate(['email' => 'required|email']));

        // Même réponse que l'adresse existe ou non
        return back()->with('success', 'Si cette adresse a un compte, un lien vient de lui être envoyé.');
    }

    public function formulaire(Request $request, string $token)
    {
        return view('motdepasse.nouveau', ['token' => $token, 'email' => is_string($request->query('email')) ? $request->query('email') : '']);
    }

    public function reinitialiser(Request $request)
    {
        $data = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'string', 'confirmed', RegleMotDePasse::defaults()],
        ]);

        $statut = Password::reset($data, function ($user, string $motDePasse) {
            $user->forceFill(['password' => $motDePasse, 'mot_de_passe_provisoire' => false, 'remember_token' => Str::random(60)])->save();
        });

        return $statut === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Mot de passe changé. Vous pouvez vous connecter.')
            : back()->withErrors(['email' => 'Ce lien est invalide ou expiré. Refaites une demande.']);
    }
}
