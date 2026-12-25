<?php

namespace App\Http\Controllers;

use App\Models\Clinique;
use App\Models\RendezVous;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'super_admin') {
            $cliniques = Clinique::withCount('utilisateurs')->get();
            $rendezVous = RendezVous::with(['clinique', 'patient', 'medecin'])->latest('date_heure_debut')->get();
        } elseif ($user->role === 'patient') {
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
