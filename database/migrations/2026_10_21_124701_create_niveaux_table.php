<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('niveaux', function (Blueprint $table) {
            $table->id('id_niveau');
            $table->foreignId('id_cycle')
                  ->constrained('cycles', 'id_cycle')
                  ->cascadeOnDelete();
            $table->string('libelle', 50);
            $table->unsignedSmallInteger('ordre');
            $table->boolean('necessite_option')->default(false);
            $table->timestamps();

            $table->unique(['id_cycle', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveaux');
    }
};