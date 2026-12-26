<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfortTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_patient_s_inscrit_sans_pouvoir_choisir_son_role(): void
    {
        $saisie = [
            'prenom' => 'Awa', 'nom' => 'Sy', 'email' => 'awa@test.sn', 'telephone' => '123',
            'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1', 'role' => 'super_admin',
        ];

        $this->post(route('patient.inscription.store'), $saisie)->assertSessionHasErrors('telephone');
        $this->post(route('patient.inscription.store'), [...$saisie, 'telephone' => '77 123 45 67'])
            ->assertRedirect(route('dashboard'));

        $this->assertSame('patient', User::where('email', 'awa@test.sn')->sole()->role);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_la_recherche_ignore_les_accents(): void
    {
        $this->seed();
        $medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
        RendezVous::create([
            'clinique_id' => $medecin->clinique_id, 'patient_id' => $patient->id, 'medecin_id' => $medecin->id,
            'date_heure_debut' => now()->addDay(), 'date_heure_fin' => now()->addDay()->addMinutes(30),
            'motif' => 'Fièvre', 'statut' => 'confirme',
        ]);

        $this->actingAs($medecin)->get(route('dashboard', ['q' => 'fievre']))->assertSee('Fièvre');
        $this->get(route('dashboard', ['q' => 'zzz']))->assertSee('Aucun résultat');
        $this->get(route('dashboard', ['statut' => 'annule']))->assertSee('Aucun résultat');
        $this->get(route('patient.index', ['q' => 'aminata']))->assertSee('Fall');
        $this->get(route('patient.index', ['q' => 'zzz']))->assertSee('Aucun patient trouvé');
    }

    public function test_une_nouvelle_clinique_voit_le_parcours_de_demarrage(): void
    {
        $this->post(route('clinique.inscription.store'), [
            'clinique_nom' => 'C', 'adresse' => 'A', 'ville' => 'Dakar', 'clinique_telephone' => '338000000',
            'clinique_email' => 'c@c.sn', 'prenom' => 'A', 'nom' => 'B', 'email' => 'a@c.sn',
            'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1',
        ]);

        $this->get(route('dashboard'))->assertSee('Pour démarrer votre clinique');
    }
}
