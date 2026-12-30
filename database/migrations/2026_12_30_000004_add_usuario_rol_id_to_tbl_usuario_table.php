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
        Schema::table('tbl_usuario', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_rol_id')->nullable()->after('usuario_id');
            $table->foreign('usuario_rol_id')->references('rol_id')->on('tbl_rol')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_usuario', function (Blueprint $table) {
            $table->dropForeign(['usuario_rol_id']);
            $table->dropColumn('usuario_rol_id');
        });
    }
};
