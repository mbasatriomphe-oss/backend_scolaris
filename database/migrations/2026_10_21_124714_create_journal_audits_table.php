<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('journal_audits', function (Blueprint $table) {
            $table->id('id_audit');
            $table->foreignId('id_user')
                  ->nullable()
                  ->constrained('utilisateurs', 'id_user')
                  ->nullOnDelete();
            $table->string('action', 50);
            $table->string('table_cible', 100);
            $table->unsignedBigInteger('id_cible')->nullable();
            $table->text('details')->nullable();
            $table->dateTime('date_action')->useCurrent();
            $table->timestamps();

            $table->index(['table_cible', 'id_cible']);
            $table->index('date_action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_audits');
    }
};