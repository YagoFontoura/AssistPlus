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
        Schema::create(table: 'TB_CIDADAO', callback: function (Blueprint $table) {
            $table->id('CD_CIDADAO');
            $table->string('NM_CIDADAO', 100);
            $table->string('EMAIL', 255);
            $table->date('DT_NASCIMENTO');
            $table->string('CEP', 20);
            $table->string('DS_CIDADE', 30);
            $table->string('DS_BAIRRO', 50);
            $table->string('DS_ENDERECO', 50);
            $table->integer('NR_ENDERECO');
            $table->string('DS_COMPLEMENTO', 255);
            $table->string('NR_IDENTIDADE', 10);
            $table->string('NR_CPF', 11);
            $table->integer('ID_USUARIO');
            $table->string('NR_TELEFONE', 30);
            $table->integer('SECAO_ELEITORAL');
            $table->string('ZONA_ELEITORAL');
            $table->string('NM_MAE', 255);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('TB_CIDADAO');
    }
};
