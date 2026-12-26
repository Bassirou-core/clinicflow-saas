<?php

namespace App\Http\Controllers;

use App\Models\AccesCarnet;
use App\Models\Consultation;
use App\Models\User;
use App\Support\Recherche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PatientController extends Controller
{
    // Les patients suivis par le médecin connecté
    public function index()
    {
        abort_unless(Auth::user()->role === 'medecin', 403);

        $patients = User::where('role', 'patient')
            ->whereHas('rendezVousPatient', fn ($q) => $q->where('medecin_id', Auth::id())->where('statut', '!=', 'annule'))
            ->orderBy('nom')
            ->get()
            ->filter(fn ($p) => Recherche::correspond("{$p->prenom} {$p->nom} {$p->telephone}", is_string(request('q')) ? request('q') : null));

        return view('patient.index', compact('patients'));
    }

    public function show(User $patient)
    {
        Gate::authorize('voirCarnet', $patient);
        $user = Auth::user();
        AccesCarnet::noter($patient->id, 'Carnet consulté');

        // Un médecin ne voit que les consultations de sa clinique
        $consultations = Consultation::with(['rendezVous.medecin', 'rendezVous.clinique', 'ordonnance.consultation.rendezVous'])
            ->whereHas('rendezVous', function ($q) use ($patient, $user) {
                $q->where('patient_id', $patient->id)
                    ->when($user->role === 'medecin', fn ($q) => $q->where('clinique_id', $user->clinique_id));
            })
            ->latest('date_consultation')
            ->get();

        // Seul le patient voit qui a ouvert son dossier
        $acces = $user->id === $patient->id
            ? AccesCarnet::with('auteur.clinique')->where('patient_id', $patient->id)->latest('id')->limit(20)->get()
            : collect();

        return view('patient.show', compact('patient', 'consultations', 'acces'));
    }

    public function update(Request $request, User $patient)
    {
        Gate::authorize('modifierCarnet', $patient);

        $patient->update($request->validate([
            'groupe_sanguin' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'allergies' => 'nullable|string|max:1000',
        ]));

        return back()->with('success', 'Carnet mis à jour.');
    }
}
