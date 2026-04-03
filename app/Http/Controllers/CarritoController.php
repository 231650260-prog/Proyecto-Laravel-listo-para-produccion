<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito', []);
        return view('carrito.index', compact('carrito'));
    }

   public function agregar(Request $request, \App\Models\Producto $producto)
{
    // 1. Obtener el carrito actual de la sesión (o un arreglo vacío si no hay nada)
    $carrito = session()->get('carrito', []);

    // 2. Si el producto ya está, aumentamos la cantidad
    if(isset($carrito[$producto->id])) {
        $carrito[$producto->id]['cantidad']++;
    } else {
        // 3. Si es nuevo, lo añadimos con sus datos
        $carrito[$producto->id] = [
            "nombre" => $producto->nombre,
            "cantidad" => 1,
            "precio" => $producto->precio,
            "id" => $producto->id
        ];
    }

    // 4. Guardar el carrito actualizado en la sesión
    session()->put('carrito', $carrito);

    return redirect()->route('carrito.index')->with('success', '¡Producto agregado!');
}

    public function actualizar(Request $request, $id)
{
    // 1. Obtenemos el carrito de la sesión
    $carrito = session()->get('carrito', []);

    // 2. Si el producto existe en el carrito, actualizamos su cantidad
    if(isset($carrito[$id])) {
        // Validamos que sea al menos 1
        $carrito[$id]['cantidad'] = $request->cantidad < 1 ? 1 : $request->cantidad;
        
        session()->put('carrito', $carrito);
    }

    return redirect()->back()->with('success', 'Cantidad actualizada correctamente');
}

    public function eliminar($id)
    {
        $carrito = session()->get('carrito', []);
        unset($carrito[$id]);
        session()->put('carrito', $carrito);
        return back()->with('success', 'Producto eliminado');
    }

    public function vaciar()
    {
        session()->forget('carrito');
        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado');
    }
}