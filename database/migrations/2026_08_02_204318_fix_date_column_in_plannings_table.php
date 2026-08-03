<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plannings', function (Blueprint $table) {
            $table->dropColumn('date'); // supprime l'ancien avec CHECK
        });

        Schema::table('plannings', function (Blueprint $table) {
            $table->date('date')->after('professeur_id'); // recrée propre
        });
    }

    public function down(): void
    {
        //
    }
};