<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Rien à faire : la colonne existe déjà dans create_formations_table.
    }

    public function down(): void
    {
        // Rien à faire.
    }
};