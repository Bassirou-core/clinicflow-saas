<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_cloche_compte_les_demandes_de_la_clinique(): void
    {
        $this->seed();
        $medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $autre = User::where('email', 'fatou.sow@clinicflow.sn')->firstOrFail();
        $patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();

        RendezVous::create([
            'clinique_id' => $medecin->clinique_id,
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date_heure_debut' => now()->addDay(),
            'date_heure_fin' => now()->addDay()->addMinutes(30),
            'motif' => 'Contrôle',
            'statut' => 'en_attente',
        ]);

        $this->actingAs($medecin)->getJson('/notifications')->assertOk()->assertExactJson(['total' => 1]);
        // Une autre clinique ne voit rien, un patient n'a pas de cloche
        $this->actingAs($autre)->getJson('/notifications')->assertExactJson(['total' => 0]);
        $this->actingAs($patient)->getJson('/notifications')->assertExactJson(['total' => null]);
        $this->actingAs($medecin)->get('/dashboard')->assertSee('cf-cloche', false);
    }
}
