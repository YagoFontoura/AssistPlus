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
        Schema::create(table: 'registro_cidadao', callback: function (Blueprint $table) {
            $table->id();
            $table->string('nome_cidadao', length: 255);
            $table->string('data_nascimento');
            $table->string('telefone');
            $table->string('endereco', length: 512);
            $table->string('bairro');
            $table->string('cep');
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
