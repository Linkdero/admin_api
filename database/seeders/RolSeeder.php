<?php

namespace Database\Seeders;

use App\Models\Rol\Rol;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Seed the application's roles.
     */
    public function run(): void
    {
        $roles = [
            [
                'rol_nombre' => 'admin',
                'rol_descripcion' => 'Control total del panel administrativo.',
            ],
            [
                'rol_nombre' => 'editor',
                'rol_descripcion' => 'Gestión de contenido del blog.',
            ],
            [
                'rol_nombre' => 'lector',
                'rol_descripcion' => 'Solo consulta de información.',
            ],
        ];

        DB::transaction(function () use ($roles): void {
            foreach ($roles as $rol) {
                Rol::query()->updateOrCreate(
                    ['rol_nombre' => $rol['rol_nombre']],
                    $rol,
                );
            }
        });
    }
}
