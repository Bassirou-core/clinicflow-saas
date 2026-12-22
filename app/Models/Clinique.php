<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clinique extends Model
{
    protected $fillable = ['nom', 'adresse', 'ville', 'telephone', 'email', 'statut_abonnement'];

    public function utilisateurs()
    {
        return $this->hasMany(User::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}
