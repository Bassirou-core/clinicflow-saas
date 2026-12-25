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

    public function encaisser(User $user, Facture $facture): bool
    {
        return $user->gere($facture->consultation->rendezVous);
    }
}
