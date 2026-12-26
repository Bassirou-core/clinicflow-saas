<?php

namespace Tests\Feature;

use App\Models\AccesCarnet;
use App\Models\Consultation;
use App\Models\Ordonnance;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SecuriteTest extends TestCase
{
    use RefreshDatabase;

    private User $medecin;
    private User $patient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $this->patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
    }

    private function consultation(): Consultation
    {
        $rdv = RendezVous::create([
            'clinique_id' => $this->medecin->clinique_id, 'patient_id' => $this->patient->id, 'medecin_id' => $this->medecin->id,
            'date_heure_debut' => now(), 'date_heure_fin' => now()->addMinutes(30), 'motif' => 'x', 'statut' => 'confirme',
        ]);
        $this->actingAs($this->medecin)->post(route('consultation.store', $rdv), ['diagnostic' => 'Grippe', 'medicaments' => 'Paracétamol']);

        return Consultation::sole();
    }

    public function test_un_dossier_medical_ne_disparait_pas_en_cascade(): void
    {
        $this->consultation();

        foreach ([$this->patient, $this->medecin, $this->medecin->clinique, RendezVous::sole()] as $parent) {
            try {
                $parent->delete();
                $this->fail('La suppression aurait dû être refusée : ' . $parent::class);
            } catch (QueryException) {
                $this->assertSame(1, Consultation::count());
            }
        }
    }

    public function test_le_patient_voit_qui_a_ouvert_son_dossier(): void
    {
        $this->consultation();
        $this->actingAs($this->medecin)->get(route('patient.show', $this->patient))->assertDontSee('Qui a consulté');
        $this->actingAs($this->patient)->get(route('patient.show', $this->patient))
            ->assertSee('Qui a consulté')->assertSee('Carnet consulté');
        $this->assertSame(1, AccesCarnet::count());
    }

    public function test_une_ordonnance_n_est_marquee_servie_qu_une_fois(): void
    {
        $code = $this->consultation()->ordonnance->code_verification;
        auth()->logout();

        $this->post(route('ordonnance.servir', $code), ['pharmacie' => 'Pharmacie A']);
        $this->post(route('ordonnance.servir', $code), ['pharmacie' => 'Pharmacie B']);

        $this->assertSame('Pharmacie A', Ordonnance::sole()->servie_par);
        $this->get(route('ordonnance.verifier', $code))->assertSee('Déjà servie');
    }

    public function test_changer_et_reinitialiser_le_mot_de_passe(): void
    {
        $this->actingAs($this->patient)->patch(route('motdepasse.update'), [
            'actuel' => 'faux', 'password' => 'nouveau-secret1', 'password_confirmation' => 'nouveau-secret1',
        ])->assertSessionHasErrors('actuel');
        $this->patch(route('motdepasse.update'), [
            'actuel' => 'password', 'password' => 'nouveau-secret1', 'password_confirmation' => 'nouveau-secret1',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('nouveau-secret1', $this->patient->fresh()->password));
        $this->post(route('logout'));

        Notification::fake();
        $this->post(route('password.email'), ['email' => $this->patient->email])->assertSessionHas('success');
        $token = null;
        Notification::assertSentTo($this->patient, ResetPassword::class, function ($n) use (&$token) {
            return (bool) ($token = $n->token);
        });

        $this->post(route('password.update'), [
            'token' => $token, 'email' => $this->patient->email,
            'password' => 'encore-un-autre1', 'password_confirmation' => 'encore-un-autre1',
        ])->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('encore-un-autre1', $this->patient->fresh()->password));
    }
}
