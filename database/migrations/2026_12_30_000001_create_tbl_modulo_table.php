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
        Schema::create('tbl_modulo', function (Blueprint $table) {
            $table->id('modulo_id');
            $table->string('modulo_nombre');
            $table->text('modulo_descripcion')->nullable();
            $table->string('modulo_icon');
            $table->timestamp('modulo_created_at')->nullable();
            $table->timestamp('modulo_updated_at')->nullable();

            $table->unique('modulo_nombre', 'modulo_nombre_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_modulo');
    }
};
