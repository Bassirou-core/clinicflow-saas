<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FactureController extends Controller
{
    public function show(Facture $facture)
    {
        $facture->load('consultation.rendezVous.patient', 'consultation.rendezVous.medecin', 'consultation.rendezVous.clinique');
        $rdv = $facture->consultation->rendezVous;

        abort_unless(Auth::id() == $rdv->patient_id || $this->peutEncaisser($facture), 403);

        return view('facture.show', [
            'facture' => $facture,
            'rdv' => $rdv,
            'peutEncaisser' => $this->peutEncaisser($facture),
        ]);
    }

    public function encaisser(Request $request, Facture $facture)
    {
        abort_unless($this->peutEncaisser($facture), 403);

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

    // Médecin du rendez-vous, ou secrétaire / admin de la même clinique
    private function peutEncaisser(Facture $facture): bool
    {
        $user = Auth::user();
        $rdv = $facture->consultation->rendezVous;

        return ($user->role === 'medecin' && $rdv->medecin_id == $user->id)
            || (in_array($user->role, ['secretaire', 'admin_clinique']) && $rdv->clinique_id == $user->clinique_id);
    }
}
