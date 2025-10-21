<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(table: 'TB_SOLIC', callback: function (Blueprint $table) {
            $table->id('CD_SOLICITANTE');
            $table->string('NM_SOLICITANTE', 50);
            $table->string('DS_LOCAL_TRABALHO', 50);
            $table->string('DS_PROFISSAO', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('TB_SOLIC');
    }
};
