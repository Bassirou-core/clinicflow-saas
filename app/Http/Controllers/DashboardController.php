<?php

namespace App\Http\Controllers;

use App\Models\Clinique;
use App\Models\PaiementAbonnement;
use App\Models\RendezVous;
use App\Models\User;
use App\Support\Recherche;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Le super admin gère la plateforme : des chiffres, aucune donnée de patient
        if ($user->role === 'super_admin') {
            $cliniques = Clinique::withCount([
                'utilisateurs as medecins_count' => fn ($q) => $q->where('role', 'medecin'),
                'utilisateurs as patients_count' => fn ($q) => $q->where('role', 'patient'),
                'rendezVous',
            ])->orderBy('nom')->get();

            $paiements = PaiementAbonnement::with('clinique')->where('statut', 'en_attente')->oldest('id')->get();

            return view('admin.dashboard', compact('cliniques', 'paiements'));
        }

        if ($user->role === 'patient') {
            $cliniques = Clinique::all();
            $rendezVous = RendezVous::with(['clinique', 'medecin.specialite'])
                ->where('patient_id', $user->id)
                ->latest('date_heure_debut')->get();
        } else {
            $cliniques = Clinique::where('id', $user->clinique_id)->get();
            $rendezVous = RendezVous::with(['patient', 'medecin'])
                ->where('clinique_id', $user->clinique_id)
                ->when($user->role === 'medecin', fn($q) => $q->where('medecin_id', $user->id))
                ->latest('date_heure_debut')->get();
        }

        $rendezVous->load('consultation.ordonnance.consultation.rendezVous', 'consultation.facture.consultation.rendezVous');

        $liste = $rendezVous->filter(fn ($r) => (! request('statut') || $r->statut === request('statut'))
            && Recherche::correspond(implode(' ', [
                $r->patient?->prenom, $r->patient?->nom, $r->medecin?->prenom, $r->medecin?->nom, $r->motif,
            ]), request()->string('q')));

        // Parcours de démarrage pour une nouvelle clinique
        $demarrage = null;

        if ($user->role === 'admin_clinique') {
            $aUnMedecin = User::where('clinique_id', $user->clinique_id)->where('role', 'medecin')->where('actif', true)->exists();
            $demarrage = $aUnMedecin && $rendezVous->isNotEmpty() ? null : [
                ['Ajouter un médecin', $aUnMedecin, route('equipe.index')],
                ['Vérifier les horaires d’ouverture', false, route('equipe.index')],
                ['Recevoir le premier rendez-vous', $rendezVous->isNotEmpty(), null],
            ];
        }

        return view('dashboard', compact('user', 'cliniques', 'rendezVous', 'liste', 'demarrage'));
    }
}
