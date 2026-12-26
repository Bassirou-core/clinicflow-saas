<?php

namespace Tests\Feature;

use App\Models\Clinique;
use App\Models\Consultation;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesTest extends TestCase
{
    use RefreshDatabase;

    private User $medecin;
    private User $patient;
    private RendezVous $rdv;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $this->patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
        $this->rdv = RendezVous::create([
            'clinique_id' => $this->medecin->clinique_id,
            'patient_id' => $this->patient->id,
            'medecin_id' => $this->medecin->id,
            'date_heure_debut' => now()->addDay(),
            'date_heure_fin' => now()->addDay()->addMinutes(30),
            'motif' => 'Contrôle',
            'statut' => 'en_attente',
        ]);
    }

    private function compte(string $role, int $cliniqueId): User
    {
        return User::create([
            'clinique_id' => $cliniqueId,
            'nom' => 'Test',
            'prenom' => $role,
            'email' => "$role$cliniqueId@test.sn",
            'password' => 'password',
            'role' => $role,
        ]);
    }

    private function cloturer(): Consultation
    {
        $this->rdv->update(['statut' => 'confirme']);
        $this->travelTo($this->rdv->date_heure_debut);
        $this->actingAs($this->medecin)->post(route('consultation.store', $this->rdv), [
            'diagnostic' => 'Grippe',
            'medicaments' => 'Paracétamol',
        ])->assertRedirect(route('dashboard'));

        return Consultation::sole();
    }

    public function test_un_patient_ne_peut_pas_confirmer_un_rendez_vous(): void
    {
        $this->actingAs($this->patient)
            ->patch(route('rdv.statut', $this->rdv), ['statut' => 'confirme'])
            ->assertForbidden();
    }

    public function test_une_autre_clinique_ne_touche_pas_au_rendez_vous(): void
    {
        $autre = Clinique::whereKeyNot($this->rdv->clinique_id)->firstOrFail();
        $secretaire = $this->compte('secretaire', $autre->id);

        $this->actingAs($secretaire)
            ->patch(route('rdv.statut', $this->rdv), ['statut' => 'annule'])
            ->assertForbidden();
        $this->actingAs($secretaire)->get(route('dashboard'))->assertDontSee('Contrôle');
    }

    public function test_la_secretaire_gere_le_rendez_vous_mais_ne_voit_pas_l_ordonnance(): void
    {
        $secretaire = $this->compte('secretaire', $this->rdv->clinique_id);
        $consultation = $this->cloturer();

        $this->actingAs($secretaire)->get(route('facture.show', $consultation->facture))->assertOk();
        $this->actingAs($secretaire)->get(route('ordonnance.pdf', $consultation->ordonnance))->assertForbidden();
    }

    public function test_la_facture_est_cloisonnee_et_payee_une_seule_fois(): void
    {
        $facture = $this->cloturer()->facture;
        $autre = Clinique::whereKeyNot($this->rdv->clinique_id)->firstOrFail();

        $this->actingAs($this->compte('admin_clinique', $autre->id))
            ->get(route('facture.show', $facture))->assertForbidden();
        $this->actingAs($this->patient)
            ->patch(route('facture.encaisser', $facture), ['mode_paiement' => 'wave'])->assertForbidden();
        $this->actingAs($this->medecin)
            ->patch(route('facture.encaisser', $facture), ['mode_paiement' => 'wave'])->assertRedirect();
        $this->actingAs($this->medecin)
            ->patch(route('facture.encaisser', $facture), ['mode_paiement' => 'carte'])->assertForbidden();
    }

    public function test_un_compte_desactive_ne_peut_pas_se_connecter(): void
    {
        $this->patient->update(['actif' => false]);

        $this->post(route('login.post'), ['email' => $this->patient->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_la_connexion_est_bloquee_apres_cinq_essais(): void
    {
        $essai = ['email' => $this->patient->email, 'password' => 'faux'];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.post'), $essai);
        }

        $this->post(route('login.post'), $essai)->assertTooManyRequests();
    }

    public function test_le_super_admin_ne_voit_aucune_donnee_patient(): void
    {
        $admin = User::where('role', 'super_admin')->firstOrFail();

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Les Almadies')
            ->assertDontSee($this->patient->prenom)
            ->assertDontSee('Contrôle');
    }
}
