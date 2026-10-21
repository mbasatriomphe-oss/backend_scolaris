<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id('id_classe');
            $table->foreignId('id_annee')
                  ->constrained('annee_scolaires', 'id_annee');
            $table->foreignId('id_niveau')
                  ->constrained('niveaux', 'id_niveau');
            $table->foreignId('id_option')
                  ->nullable()
                  ->constrained('options', 'id_option');
            $table->string('libelle', 100);
            $table->unsignedBigInteger('montant_frais_annuel')->default(0); // en centimes
            $table->unsignedSmallInteger('capacite')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(['id_annee', 'libelle']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};