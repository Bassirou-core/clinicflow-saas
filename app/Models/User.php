<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'clinique_id', 'specialite_id', 'nom', 'prenom', 'email', 'telephone',
        'password', 'role', 'actif', 'mot_de_passe_provisoire', 'numero_ordre', 'tarif_consultation',
        'bio', 'date_naissance', 'sexe', 'groupe_sanguin', 'adresse',
        'allergies', 'matricule', 'poste',
        'urgence_jeton', 'urgence_contact_nom', 'urgence_contact_telephone',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
            'mot_de_passe_provisoire' => 'boolean',
        ];
    }

    // Médecin du rendez-vous, ou secrétaire / admin de la même clinique
    public function gere(RendezVous $rdv): bool
    {
        return ($this->role === 'medecin' && $rdv->medecin_id == $this->id)
            || (in_array($this->role, ['secretaire', 'admin_clinique']) && $rdv->clinique_id == $this->clinique_id);
    }

    public function clinique()
    {
        return $this->belongsTo(Clinique::class);
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }

    public function rendezVousPatient()
    {
        return $this->hasMany(RendezVous::class, 'patient_id');
    }

    public function rendezVousMedecin()
    {
        return $this->hasMany(RendezVous::class, 'medecin_id');
    }
}
