<?php

namespace Tests\Feature\Api;

use App\Models\Modulo\Modulo;
use App\Models\Rol\Rol;
use App\Models\SubModulo\SubModulo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SubModuloControllerTest extends TestCase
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

    public function test_get_sub_modulos_filters_by_module(): void
    {
        $moduloBlog = Modulo::factory()->create(['modulo_nombre' => 'Blog']);
        $moduloUsuarios = Modulo::factory()->create(['modulo_nombre' => 'Usuarios']);
        $subModulo = SubModulo::factory()->create([
            'sub_modulo_modulo_id' => $moduloBlog->modulo_id,
            'sub_modulo_nombre' => 'Entradas',
        ]);
        SubModulo::factory()->create([
            'sub_modulo_modulo_id' => $moduloUsuarios->modulo_id,
            'sub_modulo_nombre' => 'Usuarios',
        ]);

        $response = $this->getJson('/api/sub_modulos/getSubModulos?modulo_id='.$moduloBlog->modulo_id);

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sub_modulo_id', $subModulo->sub_modulo_id)
            ->assertJsonPath('data.0.sub_modulo_nombre', 'Entradas');
    }

    public function test_set_sub_modulo_creates_a_submodule(): void
    {
        $modulo = Modulo::factory()->create(['modulo_nombre' => 'Blog']);

        $response = $this->postJson('/api/sub_modulos/setSubModulo', [
            'sub_modulo_modulo_id' => $modulo->modulo_id,
            'sub_modulo_nombre' => 'Categorías',
            'sub_modulo_descripcion' => 'Categorías de entradas.',
            'sub_modulo_icon' => 'ki-filled ki-folder',
        ]);

        $response->assertCreated()
            ->assertJson([
                'status' => 201,
                'message' => 'Recurso creado',
                'data' => [
                    'sub_modulo_modulo_id' => $modulo->modulo_id,
                    'sub_modulo_nombre' => 'Categorías',
                    'sub_modulo_descripcion' => 'Categorías de entradas.',
                    'sub_modulo_icon' => 'ki-filled ki-folder',
                    'modulo' => ['modulo_id' => $modulo->modulo_id],
                ],
            ]);

        $this->assertDatabaseHas('tbl_sub_modulo', [
            'sub_modulo_modulo_id' => $modulo->modulo_id,
            'sub_modulo_nombre' => 'Categorías',
        ]);
    }

    public function test_set_sub_modulo_validates_module_and_required_fields(): void
    {
        $response = $this->postJson('/api/sub_modulos/setSubModulo', [
            'sub_modulo_modulo_id' => 999999,
        ]);

        $response->assertUnprocessable()
            ->assertJson([
                'status' => 422,
                'message' => 'Los datos proporcionados no son válidos',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'errors' => ['sub_modulo_modulo_id', 'sub_modulo_nombre', 'sub_modulo_icon'],
                ],
            ]);
    }

    public function test_set_sub_modulo_updates_an_existing_submodule(): void
    {
        $modulo = Modulo::factory()->create(['modulo_nombre' => 'Blog']);
        $subModulo = SubModulo::factory()->create([
            'sub_modulo_modulo_id' => $modulo->modulo_id,
            'sub_modulo_nombre' => 'Entradas',
        ]);

        $response = $this->putJson('/api/sub_modulos/setSubModulo', [
            'sub_modulo_id' => $subModulo->sub_modulo_id,
            'sub_modulo_modulo_id' => $modulo->modulo_id,
            'sub_modulo_nombre' => 'Publicaciones',
            'sub_modulo_descripcion' => 'Publicaciones del blog.',
            'sub_modulo_icon' => 'ki-filled ki-notepad',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.sub_modulo_id', $subModulo->sub_modulo_id)
            ->assertJsonPath('data.sub_modulo_nombre', 'Publicaciones')
            ->assertJsonPath('data.sub_modulo_icon', 'ki-filled ki-notepad');

        $this->assertDatabaseHas('tbl_sub_modulo', [
            'sub_modulo_id' => $subModulo->sub_modulo_id,
            'sub_modulo_nombre' => 'Publicaciones',
        ]);
    }

    public function test_set_eliminar_sub_modulo_deletes_it(): void
    {
        $subModulo = SubModulo::factory()->create();

        $response = $this->deleteJson('/api/sub_modulos/setEliminarSubModulo', [
            'sub_modulo_id' => $subModulo->sub_modulo_id,
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 200,
                'message' => 'Respuesta exitosa',
                'data' => ['sub_modulo_id' => $subModulo->sub_modulo_id],
            ]);

        $this->assertDatabaseMissing('tbl_sub_modulo', ['sub_modulo_id' => $subModulo->sub_modulo_id]);
    }
}
