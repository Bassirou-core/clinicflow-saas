<?php

namespace App\Http\Controllers;

use App\Models\Clinique;
use App\Models\PaiementAbonnement;
use App\Models\RendezVous;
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

        return view('dashboard', compact('user', 'cliniques', 'rendezVous'));
    }
}
