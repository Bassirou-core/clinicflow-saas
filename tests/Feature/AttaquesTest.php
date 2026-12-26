<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AttaquesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->seed(DemoSeeder::class);
    }

    public function test_les_saisies_anormales_ne_font_pas_planter(): void
    {
        $this->post('/inscription', ['telephone' => ['1'], 'prenom' => ['a']])->assertSessionHasErrors();
        $this->get('/reinitialiser/x?email[]=a')->assertOk();

        foreach (['moussa.ndiaye@clinicflow.sn', 'patient@clinicflow.sn'] as $mail) {
            $this->actingAs(User::where('email', $mail)->first());
            $this->get('/dashboard?q[]=a&statut[]=b')->assertOk();
        }
    }

    public function test_un_compte_est_bloque_meme_en_changeant_d_adresse(): void
    {
        $essayer = fn (int $i, string $mdp) => $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.$i"])
            ->post('/login', ['email' => 'patient@clinicflow.sn', 'password' => $mdp]);

        foreach (range(1, 10) as $i) {
            $essayer($i, 'faux');
        }

        $essayer(11, 'password')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_en_tetes_et_pages_non_mises_en_cache(): void
    {
        $this->get('/login')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('X-Content-Type-Options', 'nosniff');
        $cache = $this->actingAs(User::where('email', 'patient@clinicflow.sn')->first())->get('/dashboard')->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cache);
    }

    public function test_un_mot_de_passe_provisoire_doit_etre_change(): void
    {
        $medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->first();
        $medecin->update(['mot_de_passe_provisoire' => true]);

        $this->actingAs($medecin)->get('/patients')->assertRedirect(route('motdepasse.edit'));
        $this->patch('/mot-de-passe', ['actuel' => 'password', 'password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh'])
            ->assertSessionHasErrors('password');
        $this->patch('/mot-de-passe', ['actuel' => 'password', 'password' => 'secret2027', 'password_confirmation' => 'secret2027'])
            ->assertSessionHasNoErrors();
        $this->get('/patients')->assertOk();
    }

    // Chaque page privée : visiteur renvoyé à la connexion, et jamais d'erreur serveur
    public function test_toutes_les_pages_resistent_a_un_visiteur_et_a_un_intrus(): void
    {
        $intrus = User::create(['prenom' => 'In', 'nom' => 'Trus', 'email' => 'i@x.sn', 'password' => 'secret2027', 'role' => 'patient']);
        $routes = collect(Route::getRoutes())->filter(fn ($r) => in_array('auth', $r->gatherMiddleware()) && $r->getName() !== null);
        $this->assertGreaterThan(30, $routes->count());

        $adresse = fn ($r) => '/' . preg_replace('/\{[^}]+\}/', '1', $r->uri());

        foreach ($routes as $r) {
            $this->call($r->methods()[0], $adresse($r))->assertRedirect(route('login'));
        }

        // Un patient sans dossier qui vise l'identifiant 1 n'obtient jamais les données d'autrui
        $this->actingAs($intrus);
        foreach ($routes as $r) {
            if (str_contains($r->uri(), '{')) {
                $statut = $this->call($r->methods()[0], $adresse($r))->status();
                $this->assertContains($statut, [302, 403, 404], $r->uri() . " a répondu $statut");
            }
        }
    }
}
