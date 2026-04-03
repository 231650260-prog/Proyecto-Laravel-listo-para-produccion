<?php

namespace App\Events;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductoGuardado {
    use Dispatchable, SerializesModels;

    public function __construct(
        public Producto $producto,
        public string   $accion,   // 'creado' | 'actualizado' [cite: 24]
        public ?User    $usuario = null,
    ) {}
}