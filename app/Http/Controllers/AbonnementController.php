<?php

namespace App\Http\Controllers;

use App\Models\PaiementAbonnement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AbonnementController extends Controller
{
    public function index()
    {
        $clinique = $this->clinique();
        $paiements = $clinique->paiements()->latest('id')->get();

        return view('abonnement.index', compact('clinique', 'paiements'));
    }

    // L'administrateur déclare un paiement ; le super admin le vérifie
    public function store(Request $request)
    {
        $clinique = $this->clinique();

        $data = $request->validate([
            'mode' => ['required', Rule::in(array_keys(PaiementAbonnement::MODES))],
            'reference' => 'required|string|max:100',
        ]);

        if ($clinique->paiements()->where('statut', 'en_attente')->exists()) {
            return back()->withErrors(['reference' => 'Un paiement est déjà en cours de vérification.']);
        }

        if (PaiementAbonnement::where('reference', $data['reference'])->where('statut', '!=', 'rejete')->exists()) {
            return back()->withErrors(['reference' => 'Cette référence a déjà été utilisée.']);
        }

        $clinique->paiements()->create([...$data, 'montant' => config('clinicflow.prix_mensuel')]);

        return back()->with('success', 'Paiement déclaré. Il sera activé après vérification.');
    }

    public function traiter(Request $request, PaiementAbonnement $paiement)
    {
        abort_unless(Auth::user()->role === 'super_admin', 403);

        $data = $request->validate(['decision' => 'required|in:confirme,rejete']);

        DB::transaction(function () use ($paiement, $data) {
            // Verrou : un même paiement n'ajoute jamais deux mois
            $paiement = PaiementAbonnement::lockForUpdate()->findOrFail($paiement->id);

            if ($paiement->statut !== 'en_attente') {
                return;
            }

            $paiement->update(['statut' => $data['decision']]);

            if ($data['decision'] === 'confirme') {
                $clinique = $paiement->clinique;
                // Le mois payé s'ajoute au temps restant (essai ou abonnement)
                $fin = $clinique->statut_abonnement === 'essai' ? $clinique->essai_fin : $clinique->abonnement_fin;
                $depart = $fin && $fin->gte(today()) ? $fin : today();

                $clinique->update([
                    'statut_abonnement' => 'actif',
                    'abonnement_fin' => $depart->copy()->addMonthNoOverflow(),
                ]);
            }
        });

        return back()->with('success', 'Paiement traité.');
    }

    private function clinique()
    {
        abort_unless(Auth::user()->role === 'admin_clinique' && Auth::user()->clinique, 403);

        return Auth::user()->clinique;
    }
}
