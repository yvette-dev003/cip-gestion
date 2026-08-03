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
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained()->onDelete('cascade');
            $table->foreignId('formation_id')->constrained()->onDelete('cascade');
            $table->string('numero_facture')->unique(); // F-0001 ou FAC-2026-0001
            $table->decimal('montant_total', 10, 2); // Prix de la formation
            $table->decimal('montant_verse', 10, 2)->default(0); // Ce qui a été payé
            $table->enum('mode_paiement', ['especes', 'mobile_money', 'virement'])->nullable();
            $table->enum('statut', ['impaye', 'partiel', 'paye'])->default('impaye');
            $table->integer('echeancier')->default(1); // 1 = au comptant, 2 = 2 tranches, 3 = 3 tranches
            $table->date('date_emission')->nullable(); // J'ajoute ça pour toi
            $table->date('date_echeance')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};