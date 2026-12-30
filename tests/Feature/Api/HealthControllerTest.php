<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_reports_backend_status_inside_the_standard_envelope(): void
    {
        $response = $this->getJson('/api/health/getHealth');

        $response->assertOk()
            ->assertJson([
                'status' => 200,
                'message' => 'Respuesta exitosa',
                'data' => [
                    'status' => 'ok',
                    'service' => config('app.name'),
                    'database' => 'connected',
                ],
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'status',
                    'service',
                    'laravel_version',
                    'database',
                    'records_revision',
                    'server_time',
                ],
            ]);

        $this->assertNotEmpty($response->json('data.records_revision'));
    }

    public function test_records_revision_changes_when_a_user_is_created(): void
    {
        $initialRevision = $this->getJson('/api/health/getHealth')->json('data.records_revision');

        User::factory()->create();

        $nextRevision = $this->getJson('/api/health/getHealth')->json('data.records_revision');

        $this->assertNotSame($initialRevision, $nextRevision);
    }

    public function test_records_revision_changes_when_a_user_is_updated(): void
    {
        $user = User::factory()->create();
        $initialRevision = $this->getJson('/api/health/getHealth')->json('data.records_revision');

        $this->travel(1)->seconds();
        $user->update(['usuario_nombre' => 'Nombre actualizado']);

        $nextRevision = $this->getJson('/api/health/getHealth')->json('data.records_revision');

        $this->assertNotSame($initialRevision, $nextRevision);
    }

    public function test_records_revision_changes_when_a_user_is_deleted(): void
    {
        $user = User::factory()->create();
        $initialRevision = $this->getJson('/api/health/getHealth')->json('data.records_revision');

        $user->delete();

        $nextRevision = $this->getJson('/api/health/getHealth')->json('data.records_revision');

        $this->assertNotSame($initialRevision, $nextRevision);
    }
}
