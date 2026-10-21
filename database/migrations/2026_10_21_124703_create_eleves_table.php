<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('eleves', function (Blueprint $table) {
            $table->id('id_eleve');
            $table->string('matricule', 30)->unique();
            $table->string('nom', 100);
            $table->string('postnom', 100);
            $table->string('prenom', 100);
            $table->enum('sexe', ['M', 'F']);
            $table->date('date_naissance');
            $table->string('lieu_naissance', 100)->nullable();
            $table->string('adresse', 255)->nullable();
            $table->string('telephone', 30)->nullable();
            $table->string('nom_tuteur', 150)->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->index('matricule');
            $table->index(['nom', 'postnom', 'prenom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eleves');
    }
};