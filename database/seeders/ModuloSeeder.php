<?php

namespace Database\Seeders;

use App\Models\Modulo\Modulo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuloSeeder extends Seeder
{
    /**
     * Seed the application's modules.
     */
    public function run(): void
    {
        $modulos = [
            [
                'modulo_nombre' => 'Usuarios',
                'modulo_descripcion' => 'Gestión de usuarios, roles y permisos.',
                'modulo_icon' => 'ki-filled ki-users',
            ],
            [
                'modulo_nombre' => 'Blog',
                'modulo_descripcion' => 'Contenido del blog personal.',
                'modulo_icon' => 'ki-filled ki-book',
            ],
            [
                'modulo_nombre' => 'Configuración',
                'modulo_descripcion' => 'Ajustes generales del sistema.',
                'modulo_icon' => 'ki-filled ki-setting-2',
            ],
        ];

        DB::transaction(function () use ($modulos): void {
            foreach ($modulos as $modulo) {
                Modulo::query()->updateOrCreate(
                    ['modulo_nombre' => $modulo['modulo_nombre']],
                    $modulo,
                );
            }
        });
    }
}
