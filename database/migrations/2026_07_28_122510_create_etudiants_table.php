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
        Schema::create('etudiants', function (Blueprint $table) {
        $table->id();
        $table->string('matricule')->unique();
        $table->string('nom');
        $table->string('prenoms');
        $table->date('date_naissance');
        $table->string('sexe', 1);
        $table->string('telephone')->nullable();
        $table->string('email')->nullable();
        $table->string('photo')->nullable();
        $table->foreignId('formation_id')
            ->nullable()
            ->constrained('formations')
            ->nullOnDelete();
        $table->string('statut')->default('actif');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
