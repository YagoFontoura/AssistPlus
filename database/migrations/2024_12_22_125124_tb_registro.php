<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(table: 'TB_REGISTRO', callback: function (Blueprint $table) {
            $table->id('CD_REGISTRO');
            $table->integer('CD_CIDADO');
            $table->string('DT_REGISTRO');
            $table->integer('CD_SOLICITACAO');
            $table->integer('CD_AREA');
            $table->integer('CD_TIP_PED');
            $table->string('DS_DESCRICAO');
            $table->integer('ID_USUARIO');
            $table->string('STATUS');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('TB_REGISTRO');
    }
};
