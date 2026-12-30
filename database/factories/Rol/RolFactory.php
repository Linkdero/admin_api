<?php

namespace Database\Factories\Rol;

use App\Models\Rol\Rol;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rol>
 */
class RolFactory extends Factory
{
    protected $model = Rol::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rol_nombre' => fake()->unique()->word(),
            'rol_descripcion' => fake()->sentence(),
        ];
    }
}
