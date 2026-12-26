<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            $table->timestamp('arrive_le')->nullable();
            $table->timestamp('appele_le')->nullable();
            $table->unsignedSmallInteger('numero_ticket')->nullable();
        });

        // Adresse secrète de l'écran de salle d'attente
        Schema::table('cliniques', fn (Blueprint $table) => $table->string('jeton_salle', 40)->nullable()->unique());

        Schema::table('users', function (Blueprint $table) {
            $table->string('urgence_jeton', 40)->nullable()->unique();
            $table->string('urgence_contact_nom', 100)->nullable();
            $table->string('urgence_contact_telephone', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['urgence_jeton']);
            $table->dropColumn(['urgence_jeton', 'urgence_contact_nom', 'urgence_contact_telephone']);
        });
        Schema::table('cliniques', function (Blueprint $table) {
            $table->dropUnique(['jeton_salle']);
            $table->dropColumn('jeton_salle');
        });
        Schema::table('rendez_vous', fn (Blueprint $table) => $table->dropColumn(['arrive_le', 'appele_le', 'numero_ticket']));
    }
};
