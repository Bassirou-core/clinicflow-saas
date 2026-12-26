<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NouveautesTest extends TestCase
{
    use RefreshDatabase;

    private User $medecin;
    private User $patient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->travelTo('2027-01-04 09:00');
        $this->medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $this->patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
    }

    public function test_la_file_d_attente_de_l_arrivee_a_l_appel(): void
    {
        $rdv = RendezVous::create([
            'clinique_id' => $this->medecin->clinique_id, 'patient_id' => $this->patient->id, 'medecin_id' => $this->medecin->id,
            'date_heure_debut' => today()->setTime(10, 0), 'date_heure_fin' => today()->setTime(10, 30),
            'motif' => 'x', 'statut' => 'confirme',
        ]);

        $this->actingAs($this->patient)->post(route('file.arriver', $rdv))->assertForbidden();
        $this->actingAs($this->medecin)->post(route('file.arriver', $rdv));
        $this->assertSame(1, $rdv->fresh()->numero_ticket);
        $this->get(route('file.index'))->assertOk()->assertSee('Aminata');
        $this->actingAs($this->patient)->get(route('dashboard'))->assertSee('0 personne(s) avant vous');

        $jeton = $this->medecin->clinique->fresh()->jeton_salle;
        $this->actingAs($this->medecin)->post(route('file.appeler', $rdv));
        $this->get(route('salle', $jeton))->assertOk()->assertDontSee('Aminata');
        $this->actingAs($this->patient)->get(route('dashboard'))->assertSee('votre tour');
        $this->get(route('salle', 'faux'))->assertNotFound();
    }

    public function test_la_carte_d_urgence_demande_un_accord_et_se_desactive(): void
    {
        $this->actingAs($this->patient)->post(route('urgence.activer'), [])->assertSessionHasErrors('accord');
        $this->assertNull($this->patient->fresh()->urgence_jeton);

        $this->post(route('urgence.activer'), ['accord' => 1, 'urgence_contact_telephone' => '77 000 00 00']);
        $jeton = $this->patient->fresh()->urgence_jeton;
        $this->get(route('urgence.edit'))->assertOk()->assertSee('<svg', false);
        $this->get(route('urgence.voir', $jeton))->assertOk()->assertSee('O+')->assertDontSee($this->patient->email);

        $this->delete(route('urgence.desactiver'));
        $this->get(route('urgence.voir', $jeton))->assertNotFound();
    }

    public function test_les_statistiques_sont_reservees_a_l_admin(): void
    {
        $admin = User::create([
            'clinique_id' => $this->medecin->clinique_id, 'nom' => 'A', 'prenom' => 'B',
            'email' => 'a@b.sn', 'password' => 'password', 'role' => 'admin_clinique',
        ]);

        $this->actingAs($this->medecin)->get(route('statistiques'))->assertForbidden();
        $this->actingAs($admin)->get(route('statistiques'))->assertOk()->assertSee('Non honorés');
    }
}
