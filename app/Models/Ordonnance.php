<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ordonnance extends Model
{
    protected $fillable = [
        'consultation_id', 'code_verification', 'date_emission', 'contenu_medicaments', 'servie_le', 'servie_par',
    ];

    protected $casts = ['date_emission' => 'datetime', 'servie_le' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function ($ordonnance) {
            if (empty($ordonnance->code_verification)) {
                $ordonnance->code_verification = (string) Str::uuid();
            }
        });
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }
}
