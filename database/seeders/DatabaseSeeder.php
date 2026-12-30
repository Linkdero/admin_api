<?php

namespace Database\Seeders;

use App\Models\Rol\Rol;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            ModuloSeeder::class,
            SubModuloSeeder::class,
        ]);

        $rolAdmin = Rol::query()->where('rol_nombre', 'admin')->firstOrFail();

        $usuario = User::query()->firstOrCreate(
            ['usuario_email' => 'test@example.com'],
            [
                'usuario_rol_id' => $rolAdmin->rol_id,
                'usuario_nombre' => 'Test User',
                'usuario_password' => 'password',
                'usuario_email_verified_at' => now(),
            ],
        );

        if ($usuario->usuario_rol_id === null) {
            $usuario->update(['usuario_rol_id' => $rolAdmin->rol_id]);
        }
    }
}
