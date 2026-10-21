<?php
// database/migrations/2025_01_01_000017_create_paiements_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id('id_paiement');
            $table->foreignId('id_inscription')
                  ->constrained('inscriptions', 'id_inscription')
                  ->restrictOnDelete();
            $table->foreignId('id_frais')
                  ->constrained('frais_scolaires', 'id_frais')
                  ->restrictOnDelete();
            $table->unsignedBigInteger('montant'); // centimes
            $table->date('date_paiement');
            $table->enum('mode_paiement', ['espece', 'cheque', 'virement', 'autre'])->default('espece');
            $table->string('reference_recu', 50)->unique()->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('id_user_comptable')
                  ->constrained('utilisateurs', 'id_user')
                  ->restrictOnDelete();
            $table->timestamps();

            $table->index(['id_inscription', 'id_frais']);
            $table->index('date_paiement');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};