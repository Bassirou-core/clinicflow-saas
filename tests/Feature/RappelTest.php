<?php

namespace Tests\Feature;

use App\Models\RendezVous;
use App\Models\User;
use App\Support\Whatsapp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RappelTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_numero_est_mis_au_format_international(): void
    {
        $this->assertSame('221764005566', Whatsapp::numero('+221 76 400 55 66'));
        $this->assertSame('221764005566', Whatsapp::numero('76 400 55 66'));
        $this->assertSame('221764005566', Whatsapp::numero('00221764005566'));
        $this->assertNull(Whatsapp::numero('1234'));
        $this->assertNull(Whatsapp::numero(null));
    }

    public function test_le_rappel_est_reserve_a_la_clinique_et_ne_contient_pas_le_motif(): void
    {
        $this->seed();
        $medecin = User::where('email', 'moussa.ndiaye@clinicflow.sn')->firstOrFail();
        $patient = User::where('email', 'patient@clinicflow.sn')->firstOrFail();
        $rdv = RendezVous::create([
            'clinique_id' => $medecin->clinique_id, 'patient_id' => $patient->id, 'medecin_id' => $medecin->id,
            'date_heure_debut' => now()->addDay(), 'date_heure_fin' => now()->addDay()->addMinutes(30),
            'motif' => 'Secret', 'statut' => 'confirme',
        ]);

        $this->actingAs($patient)->post(route('rdv.rappel', $rdv))->assertForbidden();
        $this->actingAs(User::where('email', 'fatou.sow@clinicflow.sn')->first())->post(route('rdv.rappel', $rdv))->assertForbidden();

        $this->actingAs($medecin)->get(route('dashboard'))->assertSee('Rappel WhatsApp');
        $lien = $this->post(route('rdv.rappel', $rdv))->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/221764005566?text=', $lien);
        $this->assertStringNotContainsString('Secret', $lien);
        $this->assertNotNull($rdv->fresh()->rappel_le);
        $this->get(route('dashboard'))->assertSee('Rappeler à nouveau');
    }
}
