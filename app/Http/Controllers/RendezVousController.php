<?php

namespace App\Http\Controllers;

use App\Models\Clinique;
use App\Models\RendezVous;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class RendezVousController extends Controller
{
    public function create()
    {
        Gate::authorize('create', RendezVous::class);

        $medecins = $this->medecinsDisponibles()->with(['clinique', 'specialite'])->orderBy('nom')->get();

        return view('rdv.create', compact('medecins'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', RendezVous::class);

        $data = $request->validate([
            'medecin_id' => 'required|exists:users,id',
            'date_heure_debut' => 'required|date|after:now',
            'motif' => 'required|string|max:255',
        ]);

        $medecin = $this->medecinsDisponibles()->findOrFail($data['medecin_id']);
        $debut = Carbon::parse($data['date_heure_debut']);
        $fin = $debut->copy()->addMinutes(30);

        $conflit = DB::transaction(function () use ($medecin, $debut, $fin, $data) {
            // Verrou sur le médecin : deux réservations simultanées passent l'une après l'autre
            User::whereKey($medecin->id)->lockForUpdate()->first();

            // Deux créneaux se chevauchent si chacun commence avant la fin de l'autre
            $pris = RendezVous::where('statut', '!=', 'annule')
                ->where(fn ($q) => $q->where('medecin_id', $medecin->id)->orWhere('patient_id', Auth::id()))
                ->where('date_heure_debut', '<', $fin)
                ->where('date_heure_fin', '>', $debut)
                ->exists();

            if (! $pris) {
                RendezVous::create([
                    'clinique_id' => $medecin->clinique_id,
                    'patient_id' => Auth::id(),
                    'medecin_id' => $medecin->id,
                    'date_heure_debut' => $debut,
                    'date_heure_fin' => $fin,
                    'motif' => $data['motif'],
                    'statut' => 'en_attente',
                ]);
            }

            return $pris;
        });

        if ($conflit) {
            return back()->withErrors(['date_heure_debut' => "Ce créneau n'est pas libre, pour ce médecin ou pour vous."])->withInput();
        }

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
        Gate::authorize('changerStatut', $rdv);

        // « termine » passe uniquement par l'enregistrement d'une consultation
        $data = $request->validate(['statut' => 'required|in:confirme,annule']);
        $rdv->update($data);

        return back()->with('success', 'Statut du rendez-vous mis à jour.');
    }
}
