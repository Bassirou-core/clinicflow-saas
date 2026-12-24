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

    // Crée la facture au tarif du médecin (une seule par consultation)
    public function genererFacture(): Facture
    {
        return $this->facture()->firstOrCreate([], [
            'numero_facture' => sprintf('FAC-%s-%06d', $this->date_consultation->format('Y'), $this->id),
            'montant_fcfa' => (int) round($this->rendezVous->medecin->tarif_consultation ?? 0),
            'statut_paiement' => 'impayee',
        ]);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }
}
