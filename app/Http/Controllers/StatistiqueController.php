<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use Illuminate\Support\Facades\Auth;

class StatistiqueController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        abort_unless($user->role === 'admin_clinique' && $user->clinique, 403);

        $debut = today()->startOfMonth()->subMonthsNoOverflow(5);
        $rdvs = RendezVous::with(['medecin', 'consultation.facture'])
            ->where('clinique_id', $user->clinique_id)
            ->where('date_heure_debut', '>=', $debut)
            ->get();

        $encaisse = fn ($liste) => $liste->sum(fn ($r) => $r->consultation?->facture?->statut_paiement === 'payee'
            ? $r->consultation->facture->montant_fcfa : 0);

        $mois = collect(range(0, 5))->mapWithKeys(function ($i) use ($debut, $rdvs, $encaisse) {
            $m = $debut->copy()->addMonthsNoOverflow($i);

            return [$m->format('m/Y') => $encaisse($rdvs->filter(fn ($r) => $r->date_heure_debut->isSameMonth($m)))];
        });

        // Confirmés, heure passée, jamais clôturés par une consultation
        $manques = $rdvs->filter(fn ($r) => $r->statut === 'confirme' && $r->date_heure_fin->isPast());

        $chiffres = [
            'Rendez-vous' => $rdvs->count(),
            'Consultations faites' => $rdvs->where('statut', 'termine')->count(),
            'Annulés' => $rdvs->where('statut', 'annule')->count(),
            'Non honorés' => $manques->count(),
        ];

        $heures = $rdvs->where('statut', '!=', 'annule')
            ->countBy(fn ($r) => $r->date_heure_debut->format('H'))->sortKeys();

        $medecins = $rdvs->groupBy('medecin_id')->map(fn ($liste) => [
            'nom' => $liste->first()->medecin->prenom . ' ' . $liste->first()->medecin->nom,
            'consultations' => $liste->where('statut', 'termine')->count(),
            'encaisse' => $encaisse($liste),
        ])->sortByDesc('encaisse');

        return view('statistiques.index', compact('mois', 'chiffres', 'heures', 'medecins', 'debut'));
    }
}
