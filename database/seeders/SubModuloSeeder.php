<?php

namespace Database\Seeders;

use App\Models\Modulo\Modulo;
use App\Models\SubModulo\SubModulo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubModuloSeeder extends Seeder
{
    /**
     * Seed the application's submodules.
     */
    public function run(): void
    {
        $subModulos = [
            'Usuarios' => [
                [
                    'sub_modulo_nombre' => 'Usuarios',
                    'sub_modulo_descripcion' => 'Administración de cuentas de usuario.',
                    'sub_modulo_icon' => 'ki-filled ki-profile-circle',
                ],
                [
                    'sub_modulo_nombre' => 'Roles',
                    'sub_modulo_descripcion' => 'Roles y permisos por usuario.',
                    'sub_modulo_icon' => 'ki-filled ki-shield-tick',
                ],
            ],
            'Blog' => [
                [
                    'sub_modulo_nombre' => 'Entradas',
                    'sub_modulo_descripcion' => 'Publicaciones del blog.',
                    'sub_modulo_icon' => 'ki-filled ki-notepad',
                ],
                [
                    'sub_modulo_nombre' => 'Categorías',
                    'sub_modulo_descripcion' => 'Categorías de las entradas.',
                    'sub_modulo_icon' => 'ki-filled ki-folder',
                ],
                [
                    'sub_modulo_nombre' => 'Comentarios',
                    'sub_modulo_descripcion' => 'Comentarios de los lectores.',
                    'sub_modulo_icon' => 'ki-filled ki-message-text',
                ],
            ],
            'Configuración' => [
                [
                    'sub_modulo_nombre' => 'General',
                    'sub_modulo_descripcion' => 'Preferencias generales del sistema.',
                    'sub_modulo_icon' => 'ki-filled ki-technology-4',
                ],
            ],
        ];

        DB::transaction(function () use ($subModulos): void {
            foreach ($subModulos as $moduloNombre => $items) {
                $modulo = Modulo::query()->where('modulo_nombre', $moduloNombre)->firstOrFail();

                foreach ($items as $item) {
                    SubModulo::query()->updateOrCreate(
                        [
                            'sub_modulo_modulo_id' => $modulo->modulo_id,
                            'sub_modulo_nombre' => $item['sub_modulo_nombre'],
                        ],
                        $item,
                    );
                }
            }
        });
    }
}
