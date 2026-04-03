<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Busca por email; si existe lo actualiza, si no, lo crea [cite: 42]
        User::updateOrCreate(
            ['email' => 'admin@uptex.edu.mx'], // Criterio de búsqueda [cite: 42]
            [
                'name'     => 'Administrador',
                'password' => bcrypt('12345678'), // Contraseña hasheada [cite: 42]
                'rol'      => 'admin',
            ]
        );
    }
}