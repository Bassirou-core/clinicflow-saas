<?php

namespace Tests\Feature;

use App\Models\Facture;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_donnees_de_demonstration_sont_creees_une_seule_fois(): void
    {
        $this->seed();
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(4, Facture::count());
        $this->assertSame(2, Facture::where('statut_paiement', 'payee')->count());

        $secretaire = User::where('email', 'secretaire.almadies@clinicflow.sn')->firstOrFail();

        $this->actingAs($secretaire)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Mariama')
            ->assertDontSee('Ndeye');
    }
}
