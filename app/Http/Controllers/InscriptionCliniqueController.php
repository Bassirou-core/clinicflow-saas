<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rules\Password;
use App\Rules\Nom;
use App\Rules\Telephone;
use App\Models\Clinique;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InscriptionCliniqueController extends Controller
{
    public function create()
    {
        return view('clinique.inscription');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'clinique_nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'clinique_telephone' => ['required', 'string', 'max:30', new Telephone],
            'clinique_email' => 'required|email|max:255|unique:cliniques,email',
            'prenom' => ['required', 'string', 'max:100', new Nom],
            'nom' => ['required', 'string', 'max:100', new Nom],
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        // La clinique et son administrateur sont créés ensemble, ou pas du tout
        $admin = DB::transaction(function () use ($data) {
            $clinique = Clinique::create([
                'nom' => $data['clinique_nom'],
                'adresse' => $data['adresse'],
                'ville' => $data['ville'],
                'telephone' => $data['clinique_telephone'],
                'email' => $data['clinique_email'],
                'statut_abonnement' => 'essai',
                'essai_fin' => today()->addDays(config('clinicflow.essai_jours')),
            ]);

            return User::create([
                'clinique_id' => $clinique->id,
                'prenom' => $data['prenom'],
                'nom' => $data['nom'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'admin_clinique',
            ]);
        });

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('equipe.index')->with('success', 'Votre clinique est créée. Ajoutez maintenant votre équipe.');
    }
}
