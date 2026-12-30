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
        Schema::create('tbl_usuario', function (Blueprint $table) {
            $table->id('usuario_id');
            $table->string('usuario_nombre');
            $table->string('usuario_email');
            $table->timestamp('usuario_email_verified_at')->nullable();
            $table->string('usuario_password');
            $table->string('usuario_remember_token', 100)->nullable();
            $table->timestamp('usuario_created_at')->nullable();
            $table->timestamp('usuario_updated_at')->nullable();

            $table->unique('usuario_email', 'usuario_email_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_usuario');
    }
};
