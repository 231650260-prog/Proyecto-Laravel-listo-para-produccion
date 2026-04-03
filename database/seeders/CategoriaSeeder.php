<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria; // <--- AGREGA ESTA LÍNEA ESPECÍFICAMENTE

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::factory(10)->create(); 
    }
}