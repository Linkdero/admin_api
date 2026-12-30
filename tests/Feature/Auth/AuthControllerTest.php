<?php

namespace Tests\Feature\Auth;

use App\Models\Rol\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuarioConRol(string $nombreRol, string $email = 'admin@example.com'): User
    {
        $rol = Rol::factory()->create(['rol_nombre' => $nombreRol]);

        return User::factory()->create([
            'usuario_rol_id' => $rol->rol_id,
            'usuario_email' => $email,
        ]);
    }

    public function test_login_returns_token_and_user_with_role(): void
    {
        $usuario = $this->crearUsuarioConRol('admin');

        $response = $this->postJson('/api/auth/setLogin', [
            'usuario_email' => $usuario->usuario_email,
            'usuario_password' => 'password',
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 200,
                'message' => 'Respuesta exitosa',
                'data' => [
                    'token_type' => 'Bearer',
                    'usuario' => [
                        'usuario_id' => $usuario->usuario_id,
                        'usuario_email' => $usuario->usuario_email,
                        'rol' => ['rol_nombre' => 'admin'],
                    ],
                ],
            ])
            ->assertJsonStructure(['data' => ['token']]);

        $this->assertNotEmpty($response->json('data.token'));
        $this->assertDatabaseHas('tbl_personal_access_token', [
            'personal_access_token_type_id' => $usuario->usuario_id,
            'personal_access_token_name' => 'admin_front',
        ]);
    }

    public function test_invalid_credentials_return_the_standard_validation_envelope(): void
    {
        $usuario = $this->crearUsuarioConRol('admin');

        $response = $this->postJson('/api/auth/setLogin', [
            'usuario_email' => $usuario->usuario_email,
            'usuario_password' => 'incorrecta',
        ]);

        $response->assertUnprocessable()
            ->assertJson([
                'status' => 422,
                'message' => 'Los datos proporcionados no son válidos',
                'data' => [
                    'errors' => [
                        'usuario_email' => ['Las credenciales no coinciden.'],
                    ],
                ],
            ]);
    }

    public function test_protected_routes_require_authentication(): void
    {
        $response = $this->getJson('/api/modulos/getModulos');

        $response->assertUnauthorized()->assertExactJson([
            'status' => 401,
            'message' => 'No autenticado',
            'data' => null,
        ]);
    }

    public function test_protected_routes_return_json_envelope_without_json_accept_header(): void
    {
        $response = $this->get('/api/modulos/getModulos');

        $response->assertUnauthorized()->assertExactJson([
            'status' => 401,
            'message' => 'No autenticado',
            'data' => null,
        ]);
    }

    public function test_non_admin_cannot_query_audit_entries(): void
    {
        $lector = $this->crearUsuarioConRol('lector', 'lector@example.com');
        $token = $lector->createToken('test', ['lector'])->plainTextToken;

        $response = $this->withToken($token)->getJson('/api/auditorias/getAuditorias');

        $response->assertForbidden()->assertExactJson([
            'status' => 403,
            'message' => 'Acceso denegado',
            'data' => null,
        ]);
    }

    public function test_lector_cannot_modify_modules(): void
    {
        $lector = $this->crearUsuarioConRol('lector', 'lector@example.com');
        $token = $lector->createToken('test', ['lector'])->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/modulos/setModulo', [
            'modulo_nombre' => 'No permitido',
            'modulo_icon' => 'ki-filled ki-users',
        ]);

        $response->assertForbidden()->assertExactJson([
            'status' => 403,
            'message' => 'Acceso denegado',
            'data' => null,
        ]);
        $this->assertDatabaseMissing('tbl_modulo', ['modulo_nombre' => 'No permitido']);
    }

    public function test_admin_can_login_use_protected_routes_and_logout(): void
    {
        $usuario = $this->crearUsuarioConRol('admin');
        $login = $this->postJson('/api/auth/setLogin', [
            'usuario_email' => $usuario->usuario_email,
            'usuario_password' => 'password',
        ]);
        $token = $login->json('data.token');

        $this->withToken($token)
            ->getJson('/api/auth/getSesion')
            ->assertOk()
            ->assertJsonPath('data.usuario_email', $usuario->usuario_email);

        $this->withToken($token)
            ->postJson('/api/modulos/setModulo', [
                'modulo_nombre' => 'Reportes',
                'modulo_icon' => 'ki-filled ki-chart-simple',
            ])
            ->assertCreated();

        $this->withToken($token)
            ->postJson('/api/auth/setLogout')
            ->assertOk()
            ->assertJson([
                'status' => 200,
                'message' => 'Sesión cerrada correctamente',
                'data' => null,
            ]);

        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/auth/getSesion')
            ->assertUnauthorized();
    }
}
