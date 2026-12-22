<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->foreignId('clinique_id')->nullable()->constrained('cliniques')->nullOnDelete();
        $table->foreignId('specialite_id')->nullable()->constrained('specialites')->nullOnDelete();
        
        // Attributs communs (Utilisateur)
        $table->string('nom');
        $table->string('prenom');
        $table->string('email')->unique();
        $table->string('telephone')->nullable();
        $table->string('password');
        $table->enum('role', ['super_admin', 'admin_clinique', 'medecin', 'secretaire', 'patient'])->default('patient');
        $table->boolean('actif')->default(true);

        // Attributs spécifiques Médecin
        $table->string('numero_ordre')->nullable();
        $table->decimal('tarif_consultation', 10, 2)->nullable();
        $table->text('bio')->nullable();

        // Attributs spécifiques Patient
        $table->date('date_naissance')->nullable();
        $table->enum('sexe', ['M', 'F'])->nullable();
        $table->string('groupe_sanguin', 5)->nullable();
        $table->string('adresse')->nullable();
        $table->text('allergies')->nullable();

        // Attributs spécifiques Secrétaire
        $table->string('matricule')->nullable();
        $table->string('poste')->nullable();

        $table->timestamp('email_verified_at')->nullable();
        $table->rememberToken();
        $table->timestamps();
    });

    Schema::create('password_reset_tokens', function (Blueprint $table) {
        $table->string('email')->primary();
        $table->string('token');
        $table->timestamp('created_at')->nullable();
    });

    Schema::create('sessions', function (Blueprint $table) {
        $table->string('id')->primary();
        $table->foreignId('user_id')->nullable()->index();
        $table->string('ip_address', 45)->nullable();
        $table->text('user_agent')->nullable();
        $table->longText('payload');
        $table->integer('last_activity')->index();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
