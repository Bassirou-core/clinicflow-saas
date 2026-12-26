<?php

namespace App\Policies;

use App\Models\Facture;
use App\Models\User;

class FacturePolicy
{
    public function view(User $user, Facture $facture): bool
    {
        $rdv = $facture->consultation->rendezVous;

        return $rdv->patient_id == $user->id || $user->gere($rdv);
    }

    // Corriger un encaissement : l'administrateur de la clinique uniquement
    public function annulerEncaissement(User $user, Facture $facture): bool
    {
        return $user->role === 'admin_clinique'
            && $facture->statut_paiement === 'payee'
            && $facture->consultation->rendezVous->clinique_id == $user->clinique_id;
    }

    public function encaisser(User $user, Facture $facture): bool
    {
        return $user->gere($facture->consultation->rendezVous);
    }
}
