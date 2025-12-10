<?php

namespace Database\Factories;

use App\Models\Libro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Libro>
 */
class LibroFactory extends Factory
{
    protected $model = Libro::class;

    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(3),
            'autor' => $this->faker->name(),
            'editora' => $this->faker->company(),
            'anio_publicacion' => $this->faker->numberBetween(1900, (int) date('Y')),
            'categoria' => $this->faker->randomElement(['Software', 'Novela', 'Ciencia', 'Historia']),
        ];
    }
}
