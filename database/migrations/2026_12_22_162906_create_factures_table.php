<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('numero_facture')->unique();
            $table->unsignedInteger('montant_fcfa');
            $table->enum('mode_paiement', ['especes', 'wave', 'orange_money', 'carte'])->nullable();
            $table->enum('statut_paiement', ['impayee', 'payee'])->default('impayee');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
