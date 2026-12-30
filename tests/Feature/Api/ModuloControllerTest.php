<?php

namespace Tests\Feature\Api;

use App\Models\Modulo\Modulo;
use App\Models\Rol\Rol;
use App\Models\SubModulo\SubModulo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ModuloControllerTest extends TestCase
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

    public function test_get_modulos_returns_modules_with_their_submodules(): void
    {
        $modulo = Modulo::factory()->create([
            'modulo_nombre' => 'Blog',
            'modulo_descripcion' => 'Contenido del blog.',
            'modulo_icon' => 'ki-filled ki-book',
        ]);
        $subModulo = SubModulo::factory()->create([
            'sub_modulo_modulo_id' => $modulo->modulo_id,
            'sub_modulo_nombre' => 'Entradas',
            'sub_modulo_icon' => 'ki-filled ki-notepad',
        ]);

        $response = $this->getJson('/api/modulos/getModulos');

        $response->assertOk()
            ->assertJson([
                'status' => 200,
                'message' => 'Respuesta exitosa',
                'data' => [
                    [
                        'modulo_id' => $modulo->modulo_id,
                        'modulo_nombre' => 'Blog',
                        'modulo_descripcion' => 'Contenido del blog.',
                        'modulo_icon' => 'ki-filled ki-book',
                        'sub_modulos' => [
                            [
                                'sub_modulo_id' => $subModulo->sub_modulo_id,
                                'sub_modulo_modulo_id' => $modulo->modulo_id,
                                'sub_modulo_nombre' => 'Entradas',
                                'sub_modulo_icon' => 'ki-filled ki-notepad',
                            ],
                        ],
                    ],
                ],
            ]);
    }

    public function test_get_modulo_returns_a_single_module(): void
    {
        $modulo = Modulo::factory()->create(['modulo_nombre' => 'Usuarios']);

        $response = $this->getJson('/api/modulos/getModulo?modulo_id='.$modulo->modulo_id);

        $response->assertOk()
            ->assertJsonPath('data.modulo_id', $modulo->modulo_id)
            ->assertJsonPath('data.modulo_nombre', 'Usuarios');
    }

    public function test_set_modulo_creates_a_module(): void
    {
        $response = $this->postJson('/api/modulos/setModulo', [
            'modulo_nombre' => 'Reportes',
            'modulo_descripcion' => 'Reportes del sistema.',
            'modulo_icon' => 'ki-filled ki-chart-simple',
        ]);

        $response->assertCreated()
            ->assertJson([
                'status' => 201,
                'message' => 'Recurso creado',
                'data' => [
                    'modulo_nombre' => 'Reportes',
                    'modulo_descripcion' => 'Reportes del sistema.',
                    'modulo_icon' => 'ki-filled ki-chart-simple',
                ],
            ]);

        $this->assertDatabaseHas('tbl_modulo', [
            'modulo_nombre' => 'Reportes',
            'modulo_icon' => 'ki-filled ki-chart-simple',
        ]);
    }

    public function test_set_modulo_validates_required_fields(): void
    {
        $response = $this->postJson('/api/modulos/setModulo', []);

        $response->assertUnprocessable()
            ->assertJson([
                'status' => 422,
                'message' => 'Los datos proporcionados no son válidos',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'errors' => ['modulo_nombre', 'modulo_icon'],
                ],
            ]);
    }

    public function test_set_modulo_updates_an_existing_module(): void
    {
        $modulo = Modulo::factory()->create([
            'modulo_nombre' => 'Configuracion',
            'modulo_icon' => 'ki-filled ki-setting-2',
        ]);

        $response = $this->putJson('/api/modulos/setModulo', [
            'modulo_id' => $modulo->modulo_id,
            'modulo_nombre' => 'Configuración',
            'modulo_descripcion' => 'Ajustes generales.',
            'modulo_icon' => 'ki-filled ki-technology-4',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.modulo_id', $modulo->modulo_id)
            ->assertJsonPath('data.modulo_nombre', 'Configuración')
            ->assertJsonPath('data.modulo_icon', 'ki-filled ki-technology-4');

        $this->assertDatabaseHas('tbl_modulo', [
            'modulo_id' => $modulo->modulo_id,
            'modulo_nombre' => 'Configuración',
            'modulo_icon' => 'ki-filled ki-technology-4',
        ]);
    }

    public function test_set_eliminar_modulo_deletes_the_module_and_its_submodules(): void
    {
        $modulo = Modulo::factory()->create();
        $subModulo = SubModulo::factory()->create(['sub_modulo_modulo_id' => $modulo->modulo_id]);

        $response = $this->deleteJson('/api/modulos/setEliminarModulo', [
            'modulo_id' => $modulo->modulo_id,
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 200,
                'message' => 'Respuesta exitosa',
                'data' => ['modulo_id' => $modulo->modulo_id],
            ]);

        $this->assertDatabaseMissing('tbl_modulo', ['modulo_id' => $modulo->modulo_id]);
        $this->assertDatabaseMissing('tbl_sub_modulo', ['sub_modulo_id' => $subModulo->sub_modulo_id]);
    }
}
