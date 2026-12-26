<?php

namespace App\Support;

use App\Models\Clinique;
use App\Models\RendezVous;
use App\Models\User;
use Carbon\Carbon;

class Agenda
{
    public const DUREE = 30;

    public const JOURS = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'];

    public static function dernierJour(): Carbon
    {
        return Carbon::today()->addDays(config('clinicflow.reservation_max_jours'))->endOfDay();
    }

    // Tous les créneaux d'ouverture de la clinique pour un jour donné
    public static function creneaux(Clinique $clinique, Carbon $jour): array
    {
        if (! in_array((string) $jour->dayOfWeekIso, explode(',', $clinique->jours_ouverture), true)) {
            return [];
        }

        $debut = $jour->copy()->setTimeFromTimeString($clinique->heure_ouverture);
        $fermeture = $jour->copy()->setTimeFromTimeString($clinique->heure_fermeture);
        $creneaux = [];

        while ($debut->copy()->addMinutes(self::DUREE)->lte($fermeture)) {
            $creneaux[] = $debut->copy();
            $debut->addMinutes(self::DUREE);
        }

        return $creneaux;
    }

    // Créneaux à venir où ni le médecin ni le patient n'ont déjà un rendez-vous
    public static function libres(User $medecin, Carbon $jour, int $patientId): array
    {
        if ($jour->gt(self::dernierJour())) {
            return [];
        }

        $pris = RendezVous::where('statut', '!=', 'annule')
            ->where(fn ($q) => $q->where('medecin_id', $medecin->id)->orWhere('patient_id', $patientId))
            ->whereDate('date_heure_debut', $jour)
            ->get(['date_heure_debut', 'date_heure_fin']);

        return array_values(array_filter(
            self::creneaux($medecin->clinique, $jour),
            fn (Carbon $c) => $c->isFuture() && ! $pris->contains(
                fn ($r) => $r->date_heure_debut->lt($c->copy()->addMinutes(self::DUREE)) && $r->date_heure_fin->gt($c)
            )
        ));
    }
}
