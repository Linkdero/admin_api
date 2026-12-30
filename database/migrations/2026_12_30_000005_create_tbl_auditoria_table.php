<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_auditoria', function (Blueprint $table) {
            $table->id('auditoria_id');
            $table->unsignedBigInteger('auditoria_usuario_id')->nullable();
            $table->unsignedBigInteger('auditoria_sub_modulo_id')->nullable();
            $table->string('auditoria_entidad', 100)->nullable();
            $table->unsignedBigInteger('auditoria_entidad_id')->nullable();
            $table->string('auditoria_crud', 20);
            $table->text('auditoria_descripcion');
            $table->json('auditoria_datos_antes')->nullable();
            $table->json('auditoria_datos_despues')->nullable();
            $table->string('auditoria_metodo_http', 10)->nullable();
            $table->string('auditoria_ruta', 255)->nullable();
            $table->unsignedSmallInteger('auditoria_estado_http')->nullable();
            $table->string('auditoria_ip', 45)->nullable();
            $table->text('auditoria_user_agent')->nullable();
            $table->timestamp('auditoria_created_at')->useCurrent();

            $table->foreign('auditoria_usuario_id')
                ->references('usuario_id')
                ->on('tbl_usuario')
                ->restrictOnDelete();
            $table->index(['auditoria_usuario_id', 'auditoria_created_at'], 'auditoria_usuario_created_index');
            $table->index(['auditoria_entidad', 'auditoria_entidad_id'], 'auditoria_entidad_index');
            $table->index(['auditoria_sub_modulo_id', 'auditoria_created_at'], 'auditoria_submodulo_created_index');
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared("
                CREATE TRIGGER tbl_auditoria_no_update
                BEFORE UPDATE ON tbl_auditoria
                BEGIN
                    SELECT RAISE(ABORT, 'La tabla tbl_auditoria es inmutable');
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER tbl_auditoria_no_delete
                BEFORE DELETE ON tbl_auditoria
                BEGIN
                    SELECT RAISE(ABORT, 'La tabla tbl_auditoria es inmutable');
                END;
            ");
        } else {
            DB::unprepared("
                CREATE TRIGGER tbl_auditoria_no_update
                BEFORE UPDATE ON tbl_auditoria
                FOR EACH ROW
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La tabla tbl_auditoria es inmutable';
            ");

            DB::unprepared("
                CREATE TRIGGER tbl_auditoria_no_delete
                BEFORE DELETE ON tbl_auditoria
                FOR EACH ROW
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La tabla tbl_auditoria es inmutable';
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS tbl_auditoria_no_update');
        DB::unprepared('DROP TRIGGER IF EXISTS tbl_auditoria_no_delete');

        Schema::dropIfExists('tbl_auditoria');
    }
};
