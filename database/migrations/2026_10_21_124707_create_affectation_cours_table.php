<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('affectation_cours', function (Blueprint $table) {
            $table->id('id_affectation');
            $table->foreignId('id_cours')
                  ->constrained('cours', 'id_cours')
                  ->cascadeOnDelete();
            $table->foreignId('id_classe')
                  ->constrained('classes', 'id_classe')
                  ->cascadeOnDelete();
            $table->foreignId('id_enseignant')
                  ->constrained('enseignants', 'id_enseignant')
                  ->restrictOnDelete();
            $table->timestamps();

            $table->unique(['id_cours', 'id_classe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectation_cours');
    }
};