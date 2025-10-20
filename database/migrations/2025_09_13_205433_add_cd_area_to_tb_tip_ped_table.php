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
        Schema::table('TB_TIP_PED', function (Blueprint $table) {
            $table->string('CD_AREA', 11)->nullable();
            // TODO: Add foreign key constraint after schema review
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('TB_TIP_PED', function (Blueprint $table) {
            $table->dropColumn('CD_AREA');
        });
    }
};
