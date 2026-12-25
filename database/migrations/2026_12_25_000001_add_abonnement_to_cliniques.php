<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cliniques', function (Blueprint $table) {
            $table->date('essai_fin')->nullable();
            // null : abonnement sans date de fin (cliniques créées avant cette mise à jour)
            $table->date('abonnement_fin')->nullable();
        });

        Schema::create('paiements_abonnement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinique_id')->constrained('cliniques')->cascadeOnDelete();
            $table->unsignedInteger('montant');
            $table->string('mode', 20);
            $table->string('reference', 100);
            $table->enum('statut', ['en_attente', 'confirme', 'rejete'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements_abonnement');
        Schema::table('cliniques', fn (Blueprint $table) => $table->dropColumn(['essai_fin', 'abonnement_fin']));
    }
};
