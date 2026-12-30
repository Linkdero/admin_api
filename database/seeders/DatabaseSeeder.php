<?php

namespace Database\Seeders;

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
        User::query()->firstOrCreate(
            ['usuario_email' => 'test@example.com'],
            [
                'usuario_nombre' => 'Test User',
                'usuario_password' => 'password',
                'usuario_email_verified_at' => now(),
            ],
        );

        $this->call([
            ModuloSeeder::class,
            SubModuloSeeder::class,
        ]);
    }
}
