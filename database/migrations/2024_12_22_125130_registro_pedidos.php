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
        Schema::create(table: 'registro_pedido', callback: function (Blueprint $table) {
            $table->id();
            $table->string('cidadao');
            $table->string('data');
            $table->string('mes');
            $table->integer('solicitante');
            $table->integer('area');
            $table->integer('tipo_pedido');
            $table->text('descricao_pedido');
            $table->text('historico');
            $table->integer('status');
            $table->integer('user_id');
            $table->date('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
