<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\User;
use App\Support\Agenda;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['medecin', 'secretaire', 'admin_clinique']) && $user->clinique, 403);

        $request->validate(['jour' => 'nullable|date_format:Y-m-d']);
        $jour = $request->filled('jour') ? Carbon::parse($request->jour) : today();

        $medecins = User::where('clinique_id', $user->clinique_id)->where('role', 'medecin')->where('actif', true)
            ->when($user->role === 'medecin', fn ($q) => $q->whereKey($user->id))
            ->orderBy('nom')->get();

        $rendezVous = RendezVous::with('patient')
            ->where('clinique_id', $user->clinique_id)
            ->where('statut', '!=', 'annule')
            ->whereDate('date_heure_debut', $jour)
            ->orderBy('date_heure_debut')->get()->groupBy('medecin_id');

        $creneaux = Agenda::creneaux($user->clinique, $jour);

        return view('agenda.index', compact('jour', 'medecins', 'rendezVous', 'creneaux'));
    }

    // Horaires d'ouverture : réservés à l'administrateur de la clinique
    public function horaires(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->role === 'admin_clinique' && $user->clinique, 403);

        $data = $request->validate([
            'heure_ouverture' => ['required', 'date_format:H:i', 'regex:/:(00|30)$/'],
            'heure_fermeture' => ['required', 'date_format:H:i', 'regex:/:(00|30)$/', 'after:heure_ouverture'],
            'jours' => ['required', 'array'],
            'jours.*' => ['integer', 'between:1,7'],
        ]);

        $user->clinique->update([
            'heure_ouverture' => $data['heure_ouverture'],
            'heure_fermeture' => $data['heure_fermeture'],
            'jours_ouverture' => implode(',', $data['jours']),
        ]);

        return back()->with('success', 'Horaires enregistrés. Les rendez-vous déjà pris ne changent pas.');
    }
}
