<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'rendez_vous_id', 'date_consultation', 'diagnostic',
        'observations', 'tension', 'poids',
    ];

    protected $casts = ['date_consultation' => 'datetime'];

    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class);
    }

    public function ordonnance()
    {
        return $this->hasOne(Ordonnance::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }
}
