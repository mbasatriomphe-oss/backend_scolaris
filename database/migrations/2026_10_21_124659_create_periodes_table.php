<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('periodes', function (Blueprint $table) {
            $table->id('id_periode');
            $table->foreignId('id_semestre')
                  ->constrained('semestres', 'id_semestre')
                  ->cascadeOnDelete();
            $table->string('libelle', 50);
            $table->enum('type', ['periode', 'examen'])->default('periode');
            $table->unsignedTinyInteger('ordre'); // 1, 2, 3
            $table->timestamps();

            $table->unique(['id_semestre', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodes');
    }
};