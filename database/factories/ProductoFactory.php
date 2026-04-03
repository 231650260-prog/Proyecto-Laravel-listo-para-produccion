<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente al factory.
     *
     * @var string
     */
    protected $model = Producto::class;

    /**
     * Define el estado predeterminado del modelo.
     *
     * @return array<string, mixed>
     */
  public function definition(): array
    {
        return [
            'nombre'       => $this->faker->words(3, true),
            'descripcion'  => $this->faker->sentence(),
            'precio'       => $this->faker->randomFloat(2, 10, 1000),
            'stock'        => $this->faker->numberBetween(1, 100), // <--- DEBE ESTAR AQUÍ
            'categoria_id' => Categoria::factory(),
        ];
    }
}