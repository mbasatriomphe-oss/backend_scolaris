<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('semestres', function (Blueprint $table) {
            $table->id('id_semestre');
            $table->foreignId('id_annee')
                  ->constrained('annee_scolaires', 'id_annee')
                  ->cascadeOnDelete();
            $table->string('libelle', 50);
            $table->unsignedTinyInteger('ordre'); // 1 ou 2
            $table->timestamps();

            $table->unique(['id_annee', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semestres');
    }
};