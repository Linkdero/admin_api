<?php

namespace Database\Factories\SubModulo;

use App\Models\Modulo\Modulo;
use App\Models\SubModulo\SubModulo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SubModulo>
 */
class SubModuloFactory extends Factory
{
    protected $model = SubModulo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sub_modulo_modulo_id' => Modulo::factory(),
            'sub_modulo_nombre' => fake()->unique()->words(2, true),
            'sub_modulo_descripcion' => fake()->sentence(),
            'sub_modulo_icon' => 'ki-filled ki-folder',
        ];
    }
}
