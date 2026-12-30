<?php

namespace Tests\Feature\Api;

use App\Models\Auditoria\Auditoria;
use App\Models\Rol\Rol;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuditoriaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $rol = Rol::factory()->create(['rol_nombre' => 'admin']);
        $this->admin = User::factory()->create(['usuario_rol_id' => $rol->rol_id]);
        Sanctum::actingAs($this->admin, ['*']);
    }

    public function test_creating_a_module_records_the_audit_entry(): void
    {
        $response = $this->postJson('/api/modulos/setModulo', [
            'modulo_nombre' => 'Reportes',
            'modulo_descripcion' => 'Reportes del sistema.',
            'modulo_icon' => 'ki-filled ki-chart-simple',
        ]);

        $response->assertCreated();
        $moduloId = $response->json('data.modulo_id');

        $auditoria = Auditoria::query()->firstOrFail();

        $this->assertSame($this->admin->usuario_id, $auditoria->auditoria_usuario_id);
        $this->assertSame('CREAR', $auditoria->auditoria_crud);
        $this->assertSame('tbl_modulo', $auditoria->auditoria_entidad);
        $this->assertSame($moduloId, $auditoria->auditoria_entidad_id);
        $this->assertSame('Creó el módulo Reportes', $auditoria->auditoria_descripcion);
        $this->assertSame(201, $auditoria->auditoria_estado_http);
        $this->assertNull($auditoria->auditoria_datos_antes);
        $this->assertSame('Reportes', $auditoria->auditoria_datos_despues['modulo_nombre']);
    }

    public function test_updating_and_deleting_a_module_records_before_and_after_values(): void
    {
        $moduloId = $this->postJson('/api/modulos/setModulo', [
            'modulo_nombre' => 'Reportes',
            'modulo_icon' => 'ki-filled ki-chart-simple',
        ])->json('data.modulo_id');

        $this->putJson('/api/modulos/setModulo', [
            'modulo_id' => $moduloId,
            'modulo_nombre' => 'Reportes avanzados',
            'modulo_icon' => 'ki-filled ki-chart-simple',
        ])->assertOk();

        $auditoriaActualizacion = Auditoria::query()
            ->where('auditoria_crud', 'ACTUALIZAR')
            ->firstOrFail();

        $this->assertSame('Actualizó el módulo Reportes avanzados', $auditoriaActualizacion->auditoria_descripcion);
        $this->assertSame('Reportes', $auditoriaActualizacion->auditoria_datos_antes['modulo_nombre']);
        $this->assertSame('Reportes avanzados', $auditoriaActualizacion->auditoria_datos_despues['modulo_nombre']);

        $this->deleteJson('/api/modulos/setEliminarModulo', ['modulo_id' => $moduloId])->assertOk();

        $auditoriaEliminacion = Auditoria::query()
            ->where('auditoria_crud', 'ELIMINAR')
            ->firstOrFail();

        $this->assertSame('Eliminó el módulo Reportes avanzados', $auditoriaEliminacion->auditoria_descripcion);
        $this->assertSame('Reportes avanzados', $auditoriaEliminacion->auditoria_datos_antes['modulo_nombre']);
        $this->assertNull($auditoriaEliminacion->auditoria_datos_despues);
    }

    public function test_submodule_audit_entries_store_the_submodule_context(): void
    {
        $moduloId = $this->postJson('/api/modulos/setModulo', [
            'modulo_nombre' => 'Blog',
            'modulo_icon' => 'ki-filled ki-book',
        ])->json('data.modulo_id');

        $subModuloId = $this->postJson('/api/sub_modulos/setSubModulo', [
            'sub_modulo_modulo_id' => $moduloId,
            'sub_modulo_nombre' => 'Entradas',
            'sub_modulo_icon' => 'ki-filled ki-notepad',
        ])->assertCreated()->json('data.sub_modulo_id');

        $auditoria = Auditoria::query()
            ->where('auditoria_entidad', 'tbl_sub_modulo')
            ->where('auditoria_crud', 'CREAR')
            ->firstOrFail();

        $this->assertSame($subModuloId, $auditoria->auditoria_entidad_id);
        $this->assertSame($subModuloId, $auditoria->auditoria_sub_modulo_id);
        $this->assertSame('Creó el submódulo Entradas', $auditoria->auditoria_descripcion);
    }

    public function test_reads_are_audited_and_deduplicated_within_the_window(): void
    {
        $this->getJson('/api/modulos/getModulos')->assertOk();
        $this->getJson('/api/modulos/getModulos')->assertOk();

        $auditorias = Auditoria::query()
            ->where('auditoria_crud', 'LEER')
            ->where('auditoria_ruta', '/api/modulos/getModulos')
            ->get();

        $this->assertCount(1, $auditorias);
        $this->assertSame('Consultó el listado de módulos', $auditorias->first()->auditoria_descripcion);
        $this->assertSame('tbl_modulo', $auditorias->first()->auditoria_entidad);
    }

    public function test_audit_table_is_immutable(): void
    {
        $this->postJson('/api/modulos/setModulo', [
            'modulo_nombre' => 'Reportes',
            'modulo_icon' => 'ki-filled ki-chart-simple',
        ])->assertCreated();

        $auditoria = Auditoria::query()->firstOrFail();

        try {
            DB::table('tbl_auditoria')
                ->where('auditoria_id', $auditoria->auditoria_id)
                ->update(['auditoria_descripcion' => 'Modificada']);
            $this->fail('La auditoría no debería permitir UPDATE.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('inmutable', $exception->getMessage());
        }

        try {
            DB::table('tbl_auditoria')
                ->where('auditoria_id', $auditoria->auditoria_id)
                ->delete();
            $this->fail('La auditoría no debería permitir DELETE.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('inmutable', $exception->getMessage());
        }

        $this->assertDatabaseHas('tbl_auditoria', [
            'auditoria_id' => $auditoria->auditoria_id,
            'auditoria_descripcion' => 'Creó el módulo Reportes',
        ]);
    }

    public function test_admin_can_query_audit_entries_with_filters(): void
    {
        $this->postJson('/api/modulos/setModulo', [
            'modulo_nombre' => 'Reportes',
            'modulo_icon' => 'ki-filled ki-chart-simple',
        ])->assertCreated();

        $response = $this->getJson('/api/auditorias/getAuditorias?crud=CREAR&entidad=tbl_modulo');

        $response->assertOk()
            ->assertJsonPath('status', 200)
            ->assertJsonPath('data.total', 1)
            ->assertJsonPath('data.data.0.auditoria_crud', 'CREAR')
            ->assertJsonPath('data.data.0.auditoria_entidad', 'tbl_modulo')
            ->assertJsonPath('data.data.0.usuario.usuario_id', $this->admin->usuario_id);

        $this->assertDatabaseCount('tbl_modulo', 1);
    }
}
