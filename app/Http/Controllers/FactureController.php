<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FactureController extends Controller
{
    public function show(Facture $facture)
    {
        $facture->load('consultation.rendezVous.patient', 'consultation.rendezVous.medecin', 'consultation.rendezVous.clinique');
        $rdv = $facture->consultation->rendezVous;

        Gate::authorize('view', $facture);

        return view('facture.show', [
            'facture' => $facture,
            'rdv' => $rdv,
            'peutEncaisser' => Gate::allows('encaisser', $facture),
        ]);
    }

    public function encaisser(Request $request, Facture $facture)
    {
        Gate::authorize('encaisser', $facture);

        $data = $request->validate([
            'mode_paiement' => 'required|in:' . implode(',', array_keys(Facture::MODES)),
        ]);

        // La condition sur le statut empêche d'encaisser deux fois la même facture
        $encaissee = Facture::whereKey($facture->id)
            ->where('statut_paiement', 'impayee')
            ->update(['mode_paiement' => $data['mode_paiement'], 'statut_paiement' => 'payee']);

        abort_unless($encaissee, 403, 'Cette facture est déjà payée.');

        return back()->with('success', 'Paiement enregistré.');
    }
}
