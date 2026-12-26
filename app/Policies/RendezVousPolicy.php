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

    // Le personnel concerné, ou le patient avant l'heure de son rendez-vous
    public function annuler(User $user, RendezVous $rdv): bool
    {
        return $this->changerStatut($user, $rdv)
            || ($rdv->patient_id == $user->id
                && in_array($rdv->statut, ['en_attente', 'confirme'])
                && $rdv->date_heure_debut->isFuture());
    }

    // Rappel : rendez-vous confirmé et à venir
    public function rappeler(User $user, RendezVous $rdv): bool
    {
        return $user->gere($rdv) && $rdv->statut === 'confirme' && $rdv->date_heure_debut->isFuture();
    }

    // Arrivée du patient : rendez-vous confirmé du jour
    public function accueillir(User $user, RendezVous $rdv): bool
    {
        return $user->gere($rdv) && $rdv->statut === 'confirme'
            && $rdv->date_heure_debut->isToday() && ! $rdv->arrive_le;
    }

    public function appeler(User $user, RendezVous $rdv): bool
    {
        return $user->gere($rdv) && $rdv->statut === 'confirme' && (bool) $rdv->arrive_le?->isToday();
    }

    public function consulter(User $user, RendezVous $rdv): bool
    {
        return $user->role === 'medecin'
            && $rdv->medecin_id == $user->id
            && $rdv->statut === 'confirme'
            && $rdv->date_heure_debut->copy()->startOfDay()->lte(now());
    }
}
