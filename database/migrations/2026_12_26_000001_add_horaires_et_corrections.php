<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cliniques', function (Blueprint $table) {
            $table->string('heure_ouverture', 5)->default('08:00');
            $table->string('heure_fermeture', 5)->default('18:00');
            // Jours ouverts : 1 = lundi ... 7 = dimanche
            $table->string('jours_ouverture', 20)->default('1,2,3,4,5,6');
        });

        Schema::table('rendez_vous', fn (Blueprint $table) => $table->string('motif_annulation')->nullable());

        // Trace de chaque correction : qui, quand, pourquoi, et l'ancienne valeur
        Schema::create('corrections', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->unsignedBigInteger('sujet_id');
            $table->foreignId('user_id')->constrained('users');
            $table->string('motif');
            $table->json('avant');
            // Code d'une ordonnance remplacée, pour que son QR code ne soit plus accepté
            $table->uuid('ancien_code')->nullable()->index();
            $table->timestamps();
            $table->index(['type', 'sujet_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corrections');
        Schema::table('rendez_vous', fn (Blueprint $table) => $table->dropColumn('motif_annulation'));
        Schema::table('cliniques', fn (Blueprint $table) => $table->dropColumn(['heure_ouverture', 'heure_fermeture', 'jours_ouverture']));
    }
};
