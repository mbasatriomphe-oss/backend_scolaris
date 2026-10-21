<?php
// database/migrations/2025_01_01_000016_create_frais_scolaires_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('frais_scolaires', function (Blueprint $table) {
            $table->id('id_frais');
            $table->foreignId('id_classe')
                  ->constrained('classes', 'id_classe')
                  ->cascadeOnDelete();
            $table->foreignId('id_semestre')
                  ->constrained('semestres', 'id_semestre')
                  ->cascadeOnDelete();
            $table->unsignedBigInteger('montant_du')->default(0); // centimes
            $table->timestamps();

            $table->unique(['id_classe', 'id_semestre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frais_scolaires');
    }
};