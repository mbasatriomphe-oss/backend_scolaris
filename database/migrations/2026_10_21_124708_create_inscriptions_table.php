<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id('id_inscription');
            $table->foreignId('id_eleve')
                  ->constrained('eleves', 'id_eleve')
                  ->restrictOnDelete();
            $table->foreignId('id_classe')
                  ->constrained('classes', 'id_classe')
                  ->restrictOnDelete();
            $table->foreignId('id_annee')
                  ->constrained('annee_scolaires', 'id_annee')
                  ->restrictOnDelete();
            $table->date('date_inscription');
            $table->enum('statut', ['actif', 'abandon', 'exclu'])->default('actif');
            $table->timestamps();

            $table->unique(['id_eleve', 'id_annee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};