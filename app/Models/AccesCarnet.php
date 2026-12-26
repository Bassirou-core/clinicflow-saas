<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccesCarnet extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'acces_carnets';

    protected $fillable = ['user_id', 'patient_id', 'action'];

    // Note l'accès d'un soignant ; le patient qui lit son propre dossier n'est pas noté
    public static function noter(int $patientId, string $action): void
    {
        if (auth()->id() !== $patientId) {
            static::create(['user_id' => auth()->id(), 'patient_id' => $patientId, 'action' => $action]);
        }
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
