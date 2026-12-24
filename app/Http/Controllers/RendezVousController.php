<?php

namespace App\Http\Controllers;

use App\Models\Clinique;
use App\Models\RendezVous;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RendezVousController extends Controller
{
    public function create()
    {
        $cliniques = Clinique::where('statut_abonnement', 'actif')->get();
        $medecins = User::with(['clinique', 'specialite'])->where('role', 'medecin')->get();
        return view('rdv.create', compact('cliniques', 'medecins'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'medecin_id' => 'required|exists:users,id',
            'date_heure_debut' => 'required|date|after:now',
            'motif' => 'required|string|max:255',
        ]);

        $medecin = User::findOrFail($data['medecin_id']);
        $debut = Carbon::parse($data['date_heure_debut']);
        $fin = $debut->copy()->addMinutes(30);

        $conflit = RendezVous::where('medecin_id', $medecin->id)
            ->where('statut', '!=', 'annule')
            ->where(function ($query) use ($debut, $fin) {
                $query->whereBetween('date_heure_debut', [$debut, $fin->copy()->subSecond()])
                      ->orWhereBetween('date_heure_fin', [$debut->copy()->addSecond(), $fin]);
            })->exists();

        if ($conflit) {
            return back()->withErrors(['date_heure_debut' => 'Ce médecin a déjà un rendez-vous sur ce créneau horaire.'])->withInput();
        }

        RendezVous::create([
            'clinique_id' => $medecin->clinique_id,
            'patient_id' => Auth::id(),
            'medecin_id' => $medecin->id,
            'date_heure_debut' => $debut,
            'date_heure_fin' => $fin,
            'motif' => $data['motif'],
            'statut' => 'en_attente',
        ]);

        return redirect()->route('dashboard')->with('success', 'Rendez-vous enregistré avec succès !');
    }

    public function updateStatut(Request $request, RendezVous $rdv)
    {
        $request->validate(['statut' => 'required|in:confirme,annule,termine']);
        $rdv->update(['statut' => $request->statut]);
        return back()->with('success', 'Statut du rendez-vous mis à jour.');
    }
}
