<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContraintesTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_reservations_sont_limitees(): void
    {
        $this->seed();
        $this->travelTo('2027-01-04 07:00');
        $medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
        $reserver = fn (string $quand) => $this->actingAs($patient)->post(route('rdv.store'), [
            'medecin_id' => $medecin->id, 'date_heure_debut' => $quand, 'motif' => 'x',
        ]);

        $reserver('2028-01-04T10:00')->assertSessionHasErrors('date_heure_debut');
        $reserver('2027-01-05T10:00')->assertSessionHasNoErrors();
        $reserver('2027-01-05T11:00')->assertSessionHasErrors('date_heure_debut'); // même médecin, même jour
        $reserver('2027-01-06T10:00')->assertSessionHasNoErrors();
        $reserver('2027-01-07T10:00')->assertSessionHasNoErrors();
        $reserver('2027-01-08T10:00')->assertSessionHasErrors('date_heure_debut'); // quatrième
        $this->assertSame(3, RendezVous::count());
    }

    public function test_les_saisies_impossibles_sont_refusees(): void
    {
        $this->post(route('patient.inscription.store'), [
            'prenom' => 'A123', 'nom' => 'Sy', 'email' => 'a@b.sn', 'telephone' => '771234567',
            'date_naissance' => '1800-01-01', 'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1',
        ])->assertSessionHasErrors(['prenom', 'date_naissance']);
    }
}
