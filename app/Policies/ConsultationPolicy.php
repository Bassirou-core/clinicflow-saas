<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    // Seul le médecin qui a fait la consultation peut la corriger
    public function corriger(User $user, Consultation $consultation): bool
    {
        return $user->role === 'medecin' && $consultation->rendezVous->medecin_id == $user->id;
    }
}
