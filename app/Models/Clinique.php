<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Clinique extends Model
{
    protected $fillable = ['nom', 'adresse', 'ville', 'telephone', 'email', 'statut_abonnement', 'essai_fin', 'abonnement_fin',
        'heure_ouverture', 'heure_fermeture', 'jours_ouverture', 'jeton_salle'];

    protected $attributes = ['heure_ouverture' => '08:00', 'heure_fermeture' => '18:00', 'jours_ouverture' => '1,2,3,4,5,6'];

    protected function casts(): array
    {
        return ['essai_fin' => 'date', 'abonnement_fin' => 'date'];
    }

    // Essai en cours, ou abonnement payé et non expiré
    public function scopeValide(Builder $query): void
    {
        $query->where(fn ($q) => $q
            ->where(fn ($q) => $q->where('statut_abonnement', 'essai')->whereDate('essai_fin', '>=', today()))
            ->orWhere(fn ($q) => $q->where('statut_abonnement', 'actif')
                ->where(fn ($q) => $q->whereNull('abonnement_fin')->orWhereDate('abonnement_fin', '>=', today()))));
    }

    public function abonnementValide(): bool
    {
        return static::valide()->whereKey($this->id)->exists();
    }

    public function utilisateurs()
    {
        return $this->hasMany(User::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }

    public function paiements()
    {
        return $this->hasMany(PaiementAbonnement::class);
    }
}
