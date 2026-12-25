<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaiementAbonnement extends Model
{
    public const MODES = ['wave' => 'Wave', 'orange_money' => 'Orange Money', 'especes' => 'Espèces'];

    protected $table = 'paiements_abonnement';

    protected $fillable = ['clinique_id', 'montant', 'mode', 'reference', 'statut'];

    public function clinique()
    {
        return $this->belongsTo(Clinique::class);
    }
}
