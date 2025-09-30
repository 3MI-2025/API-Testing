<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bebida>
 */
class BebidaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "nombre" => $this->faker->word(),
            "capacidad" => $this -> faker -> numberBetween(250, 2000),
            "stock" => $this -> faker -> numberBetween(0, 500),
            "tipo" => $this -> faker -> randomElement(['Gaseosa', 'Jugo', 'Agua', 'Cerveza']),
            "marca" => $this -> faker -> company(),
            "deleted_at" => null,
        ];
    }
}
