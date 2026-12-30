<?php

namespace Database\Factories\Modulo;

use App\Models\Modulo\Modulo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Modulo>
 */
class ModuloFactory extends Factory
{
    protected $model = Modulo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'modulo_nombre' => fake()->unique()->words(2, true),
            'modulo_descripcion' => fake()->sentence(),
            'modulo_icon' => 'ki-filled ki-users',
        ];
    }
}
