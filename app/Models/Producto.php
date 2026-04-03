<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // Esto permite que Laravel guarde la información del formulario
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock'];
}