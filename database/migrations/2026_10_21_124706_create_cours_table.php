<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id('id_cours');
            $table->string('code', 20)->unique();
            $table->string('intitule', 150);
            $table->unsignedSmallInteger('coefficient')->default(1);
            $table->foreignId('id_cycle')
                  ->constrained('cycles', 'id_cycle');
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};