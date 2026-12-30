<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_sub_modulo', function (Blueprint $table): void {
            $table->string('sub_modulo_ruta', 255)->nullable()->after('sub_modulo_icon');
            $table->unsignedSmallInteger('sub_modulo_orden')->default(0)->after('sub_modulo_ruta');
            $table->boolean('sub_modulo_activo')->default(true)->after('sub_modulo_orden');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_sub_modulo', function (Blueprint $table): void {
            $table->dropColumn(['sub_modulo_ruta', 'sub_modulo_orden', 'sub_modulo_activo']);
        });
    }
};
