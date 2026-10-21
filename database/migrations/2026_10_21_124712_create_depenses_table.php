<?php
// database/migrations/2025_01_01_000018_create_depenses_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depenses', function (Blueprint $table) {
            $table->id('id_depense');
            $table->foreignId('id_annee')
                  ->constrained('annee_scolaires', 'id_annee')
                  ->restrictOnDelete();
            $table->string('libelle', 200);
            $table->string('categorie', 100);
            $table->unsignedBigInteger('montant'); // centimes
            $table->date('date_depense');
            $table->string('beneficiaire', 150)->nullable();
            $table->string('reference_piece', 100)->nullable();
            $table->foreignId('id_user_comptable')
                  ->constrained('utilisateurs', 'id_user')
                  ->restrictOnDelete();
            $table->timestamps();

            $table->index('date_depense');
            $table->index('categorie');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};