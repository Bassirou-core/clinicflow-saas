<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\Correction;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private User $medecin;
    private User $patient;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->travelTo('2027-01-04 07:00'); // un lundi

        $this->medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $this->patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
        $this->admin = User::create([
            'clinique_id' => $this->medecin->clinique_id, 'nom' => 'A', 'prenom' => 'Admin',
            'email' => 'admin@test.sn', 'password' => 'password', 'role' => 'admin_clinique',
        ]);
    }

    private function rdv(string $debut, string $statut = 'confirme'): RendezVous
    {
        return RendezVous::create([
            'clinique_id' => $this->medecin->clinique_id, 'patient_id' => $this->patient->id, 'medecin_id' => $this->medecin->id,
            'date_heure_debut' => $debut, 'date_heure_fin' => \Carbon\Carbon::parse($debut)->addMinutes(30),
            'motif' => 'Contrôle', 'statut' => $statut,
        ]);
    }

    public function test_seuls_les_creneaux_libres_et_ouverts_sont_reservables(): void
    {
        $this->rdv('2027-01-04 10:00');
        $url = fn (string $jour) => route('rdv.create', ['medecin_id' => $this->medecin->id, 'jour' => $jour]);

        $this->actingAs($this->patient)->get($url('2027-01-04'))
            ->assertSee('value="2027-01-04T09:30"', false)
            ->assertDontSee('value="2027-01-04T10:00"', false);
        $this->get($url('2027-01-10'))->assertSee('Aucun créneau libre'); // dimanche

        foreach (['2027-01-05T03:00', '2027-01-10T10:00', '2027-01-05T09:15'] as $heure) {
            $this->post(route('rdv.store'), ['medecin_id' => $this->medecin->id, 'date_heure_debut' => $heure, 'motif' => 'x'])
                ->assertSessionHasErrors('date_heure_debut');
        }

        $this->actingAs($this->admin)->patch(route('agenda.horaires'), [
            'heure_ouverture' => '09:00', 'heure_fermeture' => '12:00', 'jours' => [7],
        ])->assertSessionHasNoErrors();
        $this->actingAs($this->patient)->get($url('2027-01-10'))->assertSee('value="2027-01-10T09:00"', false);

        $this->actingAs($this->medecin)->get(route('agenda', ['jour' => '2027-01-04']))->assertOk()->assertSee('Aminata');
        $this->actingAs($this->patient)->get(route('agenda'))->assertForbidden();
    }

    public function test_pas_de_consultation_avant_le_jour_et_le_patient_peut_annuler(): void
    {
        $rdv = $this->rdv('2027-01-06 10:00');

        $this->actingAs($this->medecin)->get(route('consultation.create', $rdv))->assertForbidden();
        $this->actingAs($this->patient)->patch(route('rdv.statut', $rdv), ['statut' => 'annule'])->assertRedirect();
        $this->assertSame('Annulé par le patient', $rdv->fresh()->motif_annulation);
    }

    public function test_la_desactivation_d_un_medecin_annule_ses_rendez_vous_a_venir(): void
    {
        $rdv = $this->rdv('2027-01-06 10:00');

        $this->actingAs($this->admin)->patch(route('equipe.basculer', $this->medecin));
        $this->assertSame('annule', $rdv->fresh()->statut);
        $this->get(route('equipe.index'))->assertSee('Prévenir sur WhatsApp');
    }

    public function test_les_corrections_sont_tracees_et_l_ancienne_ordonnance_est_refusee(): void
    {
        $rdv = $this->rdv('2027-01-04 10:00');
        $this->actingAs($this->medecin)->post(route('consultation.store', $rdv), ['diagnostic' => 'Grippe', 'medicaments' => 'Paracétamol']);
        $consultation = Consultation::sole();
        $ancien = $consultation->ordonnance->code_verification;

        $correction = ['diagnostic' => 'Angine', 'medicaments' => 'Ibuprofène', 'motif' => 'Erreur de saisie'];
        $this->actingAs($this->admin)->patch(route('consultation.update', $consultation), $correction)->assertForbidden();
        $this->actingAs($this->medecin)->patch(route('consultation.update', $consultation), $correction)->assertSessionHasNoErrors();

        $this->assertSame('Grippe', Correction::sole()->avant['diagnostic']);
        $this->get(route('ordonnance.verifier', $ancien))->assertStatus(410)->assertSee('ne pas servir');
        $this->get(route('ordonnance.verifier', $consultation->fresh()->ordonnance->code_verification))->assertOk();
        $this->get(route('patient.show', $this->patient))->assertSee('Erreur de saisie');

        $facture = $consultation->facture;
        $this->patch(route('facture.encaisser', $facture), ['mode_paiement' => 'wave']);
        $this->patch(route('facture.annuler', $facture), ['motif' => 'x'])->assertForbidden();
        $this->actingAs($this->admin)->patch(route('facture.annuler', $facture), ['motif' => 'Mauvais mode'])->assertRedirect();
        $this->assertSame('impayee', $facture->fresh()->statut_paiement);
    }
}
