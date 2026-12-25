<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    // Carnet de santé : le patient lui-même ou un médecin qui le suit
    public function voirCarnet(User $user, User $patient): bool
    {
        return $patient->role === 'patient'
            && ($user->id === $patient->id || $this->modifierCarnet($user, $patient));
    }

    public function modifierCarnet(User $user, User $patient): bool
    {
        return $user->role === 'medecin'
            && $patient->role === 'patient'
            && $patient->rendezVousPatient()
                ->where('medecin_id', $user->id)
                ->where('statut', '!=', 'annule')
                ->exists();
    }
}
