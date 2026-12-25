<?php

namespace App\Policies;

use App\Models\Ordonnance;
use App\Models\User;

class OrdonnancePolicy
{
    // Document médical : uniquement le patient et son médecin
    public function telecharger(User $user, Ordonnance $ordonnance): bool
    {
        $rdv = $ordonnance->consultation->rendezVous;

        return in_array($user->id, [$rdv->patient_id, $rdv->medecin_id]);
    }
}
