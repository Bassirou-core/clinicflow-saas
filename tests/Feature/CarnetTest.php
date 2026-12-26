<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\RendezVous;
use App\Models\User;
use App\Support\Allergies;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarnetTest extends TestCase
{
    use RefreshDatabase;

    private User $medecin;
    private User $patient;
    private RendezVous $rdv;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->travelTo('2027-01-04 07:00'); // un lundi

        $this->medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $this->patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
        $this->rdv = RendezVous::create([
            'clinique_id' => $this->medecin->clinique_id,
            'patient_id' => $this->patient->id,
            'medecin_id' => $this->medecin->id,
            'date_heure_debut' => today()->setTime(10, 0),
            'date_heure_fin' => today()->setTime(10, 30),
            'motif' => 'Contrôle',
            'statut' => 'confirme',
        ]);
    }

    public function test_le_carnet_est_reserve_au_patient_et_a_son_medecin(): void
    {
        $autre = User::where('email', 'fatou.sow@clinicflow.sn')->firstOrFail();

        $this->actingAs($this->patient)->get(route('patient.show', $this->patient))->assertOk();
        $this->actingAs($this->medecin)->get(route('patient.show', $this->patient))->assertOk();
        $this->actingAs($this->medecin)->get(route('patient.index'))->assertSee('Aminata');
        $this->actingAs($autre)->get(route('patient.show', $this->patient))->assertForbidden();
        $this->actingAs($this->patient)
            ->patch(route('patient.update', $this->patient), ['allergies' => 'x'])->assertForbidden();
    }

    public function test_une_prescription_a_risque_demande_une_confirmation(): void
    {
        $this->actingAs($this->medecin)
            ->patch(route('patient.update', $this->patient), ['allergies' => 'Pénicilline'])->assertRedirect();

        $saisie = ['diagnostic' => 'Angine', 'medicaments' => 'Amoxicilline 1 g'];

        $this->post(route('consultation.store', $this->rdv), $saisie)->assertSessionHasErrors('medicaments');
        $this->assertSame(0, Consultation::count());

        $this->post(route('consultation.store', $this->rdv), $saisie + ['confirmer_allergie' => 1])
            ->assertRedirect(route('dashboard'));
        $this->assertSame(1, Consultation::count());
    }

    public function test_la_detection_des_allergies(): void
    {
        $this->assertSame(['pénicilline'], Allergies::detecter('pénicilline', 'AMOXICILLINE 500'));
        $this->assertSame(['Aspirine'], Allergies::detecter('Aspirine', 'Aspégic 100'));
        $this->assertSame([], Allergies::detecter('Pénicilline', 'Paracétamol'));
        $this->assertSame([], Allergies::detecter(null, 'Paracétamol'));
    }

    public function test_les_creneaux_qui_se_chevauchent_sont_refuses(): void
    {
        $fatou = User::where('email', 'fatou.sow@clinicflow.sn')->firstOrFail();
        $demande = fn (User $m, string $heure) => [
            'medecin_id' => $m->id,
            'date_heure_debut' => today()->format('Y-m-d') . 'T' . $heure,
            'motif' => 'Test',
        ];

        $this->actingAs($this->patient);
        $this->post(route('rdv.store'), $demande($this->medecin, '09:45'))->assertSessionHasErrors('date_heure_debut');
        $this->post(route('rdv.store'), $demande($fatou, '10:00'))->assertSessionHasErrors('date_heure_debut');
        $this->post(route('rdv.store'), $demande($this->medecin, '10:30'))->assertSessionHasNoErrors();
        $this->assertSame(2, RendezVous::count());
    }
}
