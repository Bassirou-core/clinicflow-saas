<?php

namespace App\Policies;

use App\Models\RendezVous;
use App\Models\User;

class RendezVousPolicy
{
    // Seul un patient réserve un rendez-vous
    public function create(User $user): bool
    {
        return $user->role === 'patient';
    }

    // Confirmer ou annuler : le médecin concerné ou le personnel de la clinique
    public function changerStatut(User $user, RendezVous $rdv): bool
    {
        return $user->gere($rdv) && in_array($rdv->statut, ['en_attente', 'confirme']);
    }

    public function consulter(User $user, RendezVous $rdv): bool
    {
        return $user->role === 'medecin'
            && $rdv->medecin_id == $user->id
            && $rdv->statut === 'confirme';
    }
}
