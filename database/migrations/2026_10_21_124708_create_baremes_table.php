<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('baremes', function (Blueprint $table) {
            $table->id('id_bareme');
            $table->foreignId('id_affectation')
                  ->constrained('affectation_cours', 'id_affectation')
                  ->cascadeOnDelete();
            $table->foreignId('id_periode')
                  ->constrained('periodes', 'id_periode')
                  ->cascadeOnDelete();
            $table->decimal('bareme_max', 5, 2);
            $table->timestamps();

            $table->unique(['id_affectation', 'id_periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baremes');
    }
};