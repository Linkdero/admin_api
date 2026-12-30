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
        Schema::create('tbl_personal_access_token', function (Blueprint $table) {
            $table->id('personal_access_token_id');
            $table->string('personal_access_token_type');
            $table->unsignedBigInteger('personal_access_token_type_id');
            $table->text('personal_access_token_name');
            $table->string('personal_access_token_token', 64);
            $table->text('personal_access_token_abilities')->nullable();
            $table->timestamp('personal_access_token_last_used_at')->nullable();
            $table->timestamp('personal_access_token_expires_at')->nullable();
            $table->timestamp('personal_access_token_created_at')->nullable();
            $table->timestamp('personal_access_token_updated_at')->nullable();

            $table->index(
                ['personal_access_token_type', 'personal_access_token_type_id'],
                'personal_access_token_tokenable_index',
            );
            $table->unique('personal_access_token_token', 'personal_access_token_token_unique');
            $table->index('personal_access_token_expires_at', 'personal_access_token_expires_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_personal_access_token');
    }
};
