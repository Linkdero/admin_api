<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PersonalAccessTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_create_and_use_tokens_with_the_standard_table_and_columns(): void
    {
        $user = User::factory()->create();
        $newToken = $user->createToken('integration-token', ['servers:read']);

        Route::get('/api/_test/getProfile', function (Request $request): array {
            return [
                'usuario_id' => $request->user()->usuario_id,
                'can_read' => $request->user()->tokenCan('servers:read'),
                'can_write' => $request->user()->tokenCan('servers:write'),
            ];
        })->middleware('auth:sanctum');

        $response = $this->withToken($newToken->plainTextToken)->getJson('/api/_test/getProfile');

        $response->assertOk()->assertJson([
            'status' => 200,
            'message' => 'Respuesta exitosa',
            'data' => [
                'usuario_id' => $user->usuario_id,
                'can_read' => true,
                'can_write' => false,
            ],
        ]);

        $this->assertDatabaseHas('tbl_personal_access_token', [
            'personal_access_token_id' => $newToken->accessToken->personal_access_token_id,
            'personal_access_token_type' => User::class,
            'personal_access_token_type_id' => $user->usuario_id,
            'personal_access_token_name' => 'integration-token',
        ]);

        $this->assertNotNull($newToken->accessToken->fresh()->last_used_at);
    }
}
