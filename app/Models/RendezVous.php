<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'clinique_id',
        'patient_id',
        'medecin_id',
        'date_heure_debut',
        'date_heure_fin',
        'motif',
        'statut',
        'rappel_le',
        'motif_annulation',
        'arrive_le',
        'appele_le',
        'numero_ticket',
    ];

    protected $casts = [
        'date_heure_debut' => 'datetime',
        'date_heure_fin' => 'datetime',
        'rappel_le' => 'datetime',
        'arrive_le' => 'datetime',
        'appele_le' => 'datetime',
    ];

    // Patients arrivés aujourd'hui et pas encore vus
    public function scopeEnAttenteAujourdhui($query, int $cliniqueId): void
    {
        $query->where('clinique_id', $cliniqueId)->where('statut', 'confirme')
            ->whereDate('arrive_le', today())->orderBy('numero_ticket');
    }

    public function clinique()
    {
        return $this->belongsTo(Clinique::class);
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function consultation()
    {
        return $this->hasOne(Consultation::class);
    }
}
