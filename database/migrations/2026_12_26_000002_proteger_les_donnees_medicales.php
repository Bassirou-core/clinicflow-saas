<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // table => [colonne => table parente]
    private const LIENS = [
        'rendez_vous' => ['clinique_id' => 'cliniques', 'patient_id' => 'users', 'medecin_id' => 'users'],
        'consultations' => ['rendez_vous_id' => 'rendez_vous'],
        'ordonnances' => ['consultation_id' => 'consultations'],
        'factures' => ['consultation_id' => 'consultations'],
        'paiements_abonnement' => ['clinique_id' => 'cliniques'],
    ];

    public function up(): void
    {
        // Supprimer un parent est désormais refusé tant qu'il a un dossier
        $this->relier('restrict');

        Schema::create('acces_carnets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('patient_id')->constrained('users');
            $table->string('action', 30);
            $table->timestamp('created_at');
            $table->index(['patient_id', 'created_at']);
        });

        Schema::table('ordonnances', function (Blueprint $table) {
            $table->timestamp('servie_le')->nullable();
            $table->string('servie_par', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ordonnances', fn (Blueprint $table) => $table->dropColumn(['servie_le', 'servie_par']));
        Schema::dropIfExists('acces_carnets');
        $this->relier('cascade');
    }

    private function relier(string $regle): void
    {
        foreach (self::LIENS as $nom => $colonnes) {
            Schema::table($nom, function (Blueprint $table) use ($colonnes, $regle) {
                foreach ($colonnes as $colonne => $parent) {
                    $table->dropForeign([$colonne]);
                    $table->foreign($colonne)->references('id')->on($parent)->onDelete($regle);
                }
            });
        }
    }
};
