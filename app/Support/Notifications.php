<?php

namespace App\Support;

use App\Models\PaiementAbonnement;
use App\Models\RendezVous;
use App\Models\User;

// Ce qui attend une action de l'utilisateur : des demandes à confirmer ou des paiements à vérifier
class Notifications
{
    // null : ce rôle n'a pas de cloche
    public static function total(User $user): ?int
    {
        if ($user->role === 'super_admin') {
            return PaiementAbonnement::where('statut', 'en_attente')->count();
        }

        if (! in_array($user->role, ['medecin', 'secretaire', 'admin_clinique']) || ! $user->clinique_id) {
            return null;
        }

        return RendezVous::where('clinique_id', $user->clinique_id)
            ->when($user->role === 'medecin', fn ($q) => $q->where('medecin_id', $user->id))
            ->where('statut', 'en_attente')
            ->where('date_heure_debut', '>=', today())
            ->count();
    }
}
