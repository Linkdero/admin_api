<?php

namespace App\Services\Health;

use Illuminate\Support\Facades\DB;
use Throwable;

class HealthService
{
    /**
     * @return array{status: string, service: string, laravel_version: string, database: string, records_revision: ?string, server_time: string}
     */
    public function getHealth(): array
    {
        try {
            $snapshot = DB::table('tbl_usuario')
                ->selectRaw('COUNT(*) as total, MAX(usuario_created_at) as last_created_at, MAX(usuario_updated_at) as last_updated_at')
                ->first();

            $revision = hash('xxh128', implode('|', [
                (string) $snapshot->total,
                (string) $snapshot->last_created_at,
                (string) $snapshot->last_updated_at,
            ]));

            return [
                'status' => 'ok',
                'service' => config('app.name'),
                'laravel_version' => app()->version(),
                'database' => 'connected',
                'records_revision' => $revision,
                'server_time' => now()->toIso8601String(),
            ];
        } catch (Throwable $exception) {
            report($exception);

            return [
                'status' => 'error',
                'service' => config('app.name'),
                'laravel_version' => app()->version(),
                'database' => 'unavailable',
                'records_revision' => null,
                'server_time' => now()->toIso8601String(),
            ];
        }
    }
}
