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
                ['sub_modulo_nombre' => 'Usuarios', 'sub_modulo_descripcion' => 'Administración de cuentas de usuario.', 'sub_modulo_icon' => 'ki-filled ki-profile-circle', 'sub_modulo_ruta' => '/usuarios', 'sub_modulo_orden' => 1, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Roles', 'sub_modulo_descripcion' => 'Roles y permisos por usuario.', 'sub_modulo_icon' => 'ki-filled ki-shield-tick', 'sub_modulo_ruta' => '/roles', 'sub_modulo_orden' => 2, 'sub_modulo_activo' => true],
            ],
            'Blog' => [
                ['sub_modulo_nombre' => 'Publicaciones', 'sub_modulo_descripcion' => 'Artículos, reviews, tops y curiosidades.', 'sub_modulo_icon' => 'ki-filled ki-notepad', 'sub_modulo_ruta' => '/blog/publicaciones', 'sub_modulo_orden' => 1, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Categorías', 'sub_modulo_descripcion' => 'Temas principales del blog.', 'sub_modulo_icon' => 'ki-filled ki-folder', 'sub_modulo_ruta' => '/blog/categorias', 'sub_modulo_orden' => 2, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Etiquetas', 'sub_modulo_descripcion' => 'Palabras clave.', 'sub_modulo_icon' => 'ki-filled ki-badge', 'sub_modulo_ruta' => '/blog/etiquetas', 'sub_modulo_orden' => 3, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Obras', 'sub_modulo_descripcion' => 'Juegos, animes, cómics, series y películas.', 'sub_modulo_icon' => 'ki-filled ki-abstract-26', 'sub_modulo_ruta' => '/blog/obras', 'sub_modulo_orden' => 4, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Series', 'sub_modulo_descripcion' => 'Artículos por partes.', 'sub_modulo_icon' => 'ki-filled ki-element-11', 'sub_modulo_ruta' => '/blog/series', 'sub_modulo_orden' => 5, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Multimedia', 'sub_modulo_descripcion' => 'Imágenes y archivos.', 'sub_modulo_icon' => 'ki-filled ki-picture', 'sub_modulo_ruta' => '/blog/multimedia', 'sub_modulo_orden' => 6, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Comentarios', 'sub_modulo_descripcion' => 'Moderación de comentarios.', 'sub_modulo_icon' => 'ki-filled ki-message-text', 'sub_modulo_ruta' => '/blog/comentarios', 'sub_modulo_orden' => 7, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Suscriptores', 'sub_modulo_descripcion' => 'Boletín por correo.', 'sub_modulo_icon' => 'ki-filled ki-sms', 'sub_modulo_ruta' => '/blog/suscriptores', 'sub_modulo_orden' => 8, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Redirecciones', 'sub_modulo_descripcion' => 'URLs que cambiaron.', 'sub_modulo_icon' => 'ki-filled ki-route', 'sub_modulo_ruta' => '/blog/redirecciones', 'sub_modulo_orden' => 9, 'sub_modulo_activo' => true],
                ['sub_modulo_nombre' => 'Estadísticas', 'sub_modulo_descripcion' => 'Vistas y publicaciones populares.', 'sub_modulo_icon' => 'ki-filled ki-chart-simple', 'sub_modulo_ruta' => '/blog/estadisticas', 'sub_modulo_orden' => 10, 'sub_modulo_activo' => true],
            ],
            'Configuración' => [
                ['sub_modulo_nombre' => 'General', 'sub_modulo_descripcion' => 'Preferencias generales del sistema.', 'sub_modulo_icon' => 'ki-filled ki-technology-4', 'sub_modulo_ruta' => '/configuracion', 'sub_modulo_orden' => 1, 'sub_modulo_activo' => true],
            ],
        ];

        DB::transaction(function () use ($subModulos): void {
            foreach ($subModulos as $moduloNombre => $items) {
                $modulo = Modulo::query()->where('modulo_nombre', $moduloNombre)->firstOrFail();
                $nombres = array_column($items, 'sub_modulo_nombre');

                SubModulo::query()
                    ->where('modulo_id', $modulo->modulo_id)
                    ->whereNotIn('sub_modulo_nombre', $nombres)
                    ->delete();

                foreach ($items as $item) {
                    SubModulo::query()->updateOrCreate(
                        [
                            'modulo_id' => $modulo->modulo_id,
                            'sub_modulo_nombre' => $item['sub_modulo_nombre'],
                        ],
                        $item,
                    );
                }
            }
        });
    }
}
