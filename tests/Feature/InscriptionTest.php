<?php

namespace Tests\Feature;

use App\Models\Clinique;
use App\Models\PaiementAbonnement;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InscriptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function inscrire(): User
    {
        $this->post(route('clinique.inscription.store'), [
            'clinique_nom' => 'Clinique Test', 'adresse' => 'Mermoz', 'ville' => 'Dakar',
            'clinique_telephone' => '338000000', 'clinique_email' => 'test@clinique.sn',
            'prenom' => 'Awa', 'nom' => 'Diop', 'email' => 'awa@clinique.sn',
            'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1',
        ])->assertRedirect(route('equipe.index'));

        return User::where('email', 'awa@clinique.sn')->firstOrFail();
    }

    private function ajouterMedecin(): User
    {
        $this->post(route('equipe.store'), [
            'role' => 'medecin', 'prenom' => 'Ibou', 'nom' => 'Sarr', 'email' => 'ibou@clinique.sn',
            'password' => 'motdepasse1', 'specialite_id' => Specialite::first()->id, 'tarif_consultation' => 15000,
        ])->assertSessionHasNoErrors();

        return User::where('email', 'ibou@clinique.sn')->firstOrFail();
    }

    public function test_une_clinique_inscrite_est_en_essai_et_cree_son_equipe(): void
    {
        $admin = $this->inscrire();
        $this->assertAuthenticatedAs($admin);
        $this->assertSame('admin_clinique', $admin->role);
        $this->assertSame('essai', $admin->clinique->statut_abonnement);
        $this->assertTrue($admin->clinique->abonnementValide());

        $medecin = $this->ajouterMedecin();
        $this->assertSame($admin->clinique_id, $medecin->clinique_id);
        $this->get(route('equipe.index'))->assertOk()->assertSee('Ibou');
        $this->get(route('abonnement.index'))->assertOk();

        $patient = User::where('role', 'patient')->firstOrFail();
        $this->actingAs($patient)->get(route('rdv.create'))->assertSee('Sarr');

        // Essai terminé : plus de réservation
        $this->travel(15)->days();
        $this->get(route('rdv.create'))->assertDontSee('Sarr');
    }

    public function test_un_admin_ne_gere_que_sa_propre_equipe(): void
    {
        $this->inscrire();
        $etranger = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();

        $this->patch(route('equipe.basculer', $etranger))->assertForbidden();
        $this->post(route('equipe.store'), [
            'role' => 'super_admin', 'prenom' => 'X', 'nom' => 'Y', 'email' => 'x@y.sn', 'password' => 'motdepasse1',
        ])->assertSessionHasErrors('role');
        $this->actingAs($etranger)->get(route('equipe.index'))->assertForbidden();
    }

    public function test_un_compte_desactive_perd_sa_session(): void
    {
        $this->inscrire();
        $medecin = $this->ajouterMedecin();
        $this->patch(route('equipe.basculer', $medecin));

        $this->actingAs($medecin->fresh())->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_seul_le_super_admin_confirme_un_paiement_et_une_seule_fois(): void
    {
        $admin = $this->inscrire();
        $this->post(route('abonnement.store'), ['mode' => 'wave', 'reference' => 'TX-1']);
        $paiement = PaiementAbonnement::firstOrFail();
        $this->patch(route('abonnement.traiter', $paiement), ['decision' => 'confirme'])->assertForbidden();

        $super = User::where('role', 'super_admin')->firstOrFail();
        $this->actingAs($super)->get(route('dashboard'))->assertOk()->assertSee('TX-1');
        $this->patch(route('abonnement.traiter', $paiement), ['decision' => 'confirme']);
        $this->patch(route('abonnement.traiter', $paiement), ['decision' => 'confirme']);

        $clinique = Clinique::find($admin->clinique_id);
        $this->assertSame('actif', $clinique->statut_abonnement);
        $this->assertTrue($clinique->abonnement_fin->isSameDay(today()->addDays(14)->addMonthNoOverflow()));
    }
}
