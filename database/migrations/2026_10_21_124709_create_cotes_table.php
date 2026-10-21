<?php
// database/migrations/2025_01_01_000015_create_cotes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cotes', function (Blueprint $table) {
            $table->id('id_cote');
            $table->foreignId('id_affectation')
                  ->constrained('affectation_cours', 'id_affectation')
                  ->cascadeOnDelete();
            $table->foreignId('id_periode')
                  ->constrained('periodes', 'id_periode')
                  ->cascadeOnDelete();
            $table->foreignId('id_eleve')
                  ->constrained('eleves', 'id_eleve')
                  ->cascadeOnDelete();
            $table->decimal('valeur', 5, 2);
            $table->dateTime('date_saisie');
            $table->foreignId('id_user_saisie')
                  ->constrained('utilisateurs', 'id_user')
                  ->restrictOnDelete();
            $table->timestamps();

            $table->unique(['id_affectation', 'id_periode', 'id_eleve'], 'uk_cote_unique');
            $table->index(['id_affectation', 'id_periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotes');
    }
};