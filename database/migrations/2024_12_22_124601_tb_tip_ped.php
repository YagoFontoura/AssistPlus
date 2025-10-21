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
        Schema::create(table: 'TB_TIP_PED', callback: function (Blueprint $table) {
            $table->id('CD_TIP_PED');
            $table->string('DS_TIP_PED', 30);
            $table->integer('CD_CATEGORIA');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('TB_TIP_PED');
    }
};
