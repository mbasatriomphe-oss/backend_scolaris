<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('login', 50)->unique();
            $table->string('mot_de_passe_hash', 255);
            $table->string('nom_complet', 150);
            $table->enum('role', ['admin', 'enseignant', 'comptable']);
            $table->foreignId('id_enseignant')
                  ->nullable()
                  ->constrained('enseignants', 'id_enseignant')
                  ->nullOnDelete();
            $table->boolean('actif')->default(true);
            $table->timestamp('derniere_connexion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};