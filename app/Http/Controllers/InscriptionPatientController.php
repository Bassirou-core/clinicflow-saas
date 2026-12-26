<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rules\Password;
use App\Rules\Nom;
use App\Models\User;
use App\Support\Whatsapp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscriptionPatientController extends Controller
{
    public function create()
    {
        return view('patient.inscription');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'prenom' => ['required', 'string', 'max:100', new Nom],
            'nom' => ['required', 'string', 'max:100', new Nom],
            'email' => 'required|email|max:255|unique:users,email',
            // Le numéro sert aux rappels : il doit être utilisable sur WhatsApp
            'telephone' => ['required', 'string', 'max:30', function ($champ, $valeur, $echec) {
                if (! is_string($valeur) || ! Whatsapp::numero($valeur)) {
                    $echec('Le numéro de téléphone est invalide. Exemple : 77 123 45 67.');
                }
            }],
            'date_naissance' => 'nullable|date|before:today|after:1900-01-01',
            'sexe' => 'nullable|in:M,F',
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        // Le rôle est imposé ici : il ne vient jamais du formulaire
        $patient = User::create([...$data, 'role' => 'patient']);

        Auth::login($patient);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Votre compte est créé. Vous pouvez prendre rendez-vous.');
    }
}
