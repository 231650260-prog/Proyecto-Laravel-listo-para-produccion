<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;  // <--- IMPORTANTE
use App\Models\Categoria; // <--- IMPORTANTE

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::factory(50)->create([
            'categoria_id' => fn() => Categoria::inRandomOrder()->first()->id,
        ]);
    }
}
