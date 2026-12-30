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
        Schema::create('tbl_sub_modulo', function (Blueprint $table) {
            $table->id('sub_modulo_id');
            $table->unsignedBigInteger('sub_modulo_modulo_id');
            $table->string('sub_modulo_nombre');
            $table->text('sub_modulo_descripcion')->nullable();
            $table->string('sub_modulo_icon');
            $table->timestamp('sub_modulo_created_at')->nullable();
            $table->timestamp('sub_modulo_updated_at')->nullable();

            $table->unique(
                ['sub_modulo_modulo_id', 'sub_modulo_nombre'],
                'sub_modulo_modulo_nombre_unique',
            );
            $table->foreign('sub_modulo_modulo_id')
                ->references('modulo_id')
                ->on('tbl_modulo')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_sub_modulo');
    }
};
