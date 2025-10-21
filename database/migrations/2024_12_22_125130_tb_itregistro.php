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
        Schema::create(table: 'TB_ITREGISTRO', callback: function (Blueprint $table) {
            $table->id('CD_ITREGISTRO');
            $table->integer('CD_REGISTRO');
            $table->date('DT_ITREGISTRO');
            $table->text('HISTORICO');
            $table->string('STATUS', 1);
            $table->integer('ID_USUARIO');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('TB_ITREGISTRO');
    }
};
