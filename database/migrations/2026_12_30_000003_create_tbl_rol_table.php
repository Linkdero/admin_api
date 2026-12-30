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
        Schema::create('tbl_rol', function (Blueprint $table) {
            $table->id('rol_id');
            $table->string('rol_nombre');
            $table->text('rol_descripcion')->nullable();
            $table->timestamp('rol_created_at')->nullable();
            $table->timestamp('rol_updated_at')->nullable();

            $table->unique('rol_nombre', 'rol_nombre_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_rol');
    }
};
