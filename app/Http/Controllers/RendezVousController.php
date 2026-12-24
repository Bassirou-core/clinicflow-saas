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
        abort_unless(Auth::user()->role === 'patient', 403);

        $medecins = $this->medecinsDisponibles()->with(['clinique', 'specialite'])->orderBy('nom')->get();

        return view('rdv.create', compact('medecins'));
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'patient', 403);

        $data = $request->validate([
            'medecin_id' => 'required|exists:users,id',
            'date_heure_debut' => 'required|date|after:now',
            'motif' => 'required|string|max:255',
        ]);

        $medecin = $this->medecinsDisponibles()->findOrFail($data['medecin_id']);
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

    // Médecins actifs dont la clinique a un abonnement actif
    private function medecinsDisponibles()
    {
        return User::where('role', 'medecin')
            ->where('actif', true)
            ->whereIn('clinique_id', Clinique::where('statut_abonnement', 'actif')->select('id'));
    }

    public function updateStatut(Request $request, RendezVous $rdv)
    {
        $user = Auth::user();

        $autorise = ($user->role === 'medecin' && $rdv->medecin_id == $user->id)
            || (in_array($user->role, ['secretaire', 'admin_clinique']) && $rdv->clinique_id == $user->clinique_id);

        abort_unless($autorise && in_array($rdv->statut, ['en_attente', 'confirme']), 403);

        // « termine » passe uniquement par l'enregistrement d'une consultation
        $data = $request->validate(['statut' => 'required|in:confirme,annule']);
        $rdv->update($data);

        return back()->with('success', 'Statut du rendez-vous mis à jour.');
    }
}
