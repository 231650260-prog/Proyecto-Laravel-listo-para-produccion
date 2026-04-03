<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Http\Requests\ProductoRequest;
use App\Events\ProductoGuardado; 
use App\Jobs\GenerarReporteCsv; 
use Illuminate\Http\Request;

class ProductoController extends Controller
{   
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    public function create() 
    { 
        return view('productos.create'); 
    }

    public function store(Request $request)
{
    // 1. Validar (si algo falla aquí, Laravel te regresa al formulario)
    $request->validate([
        'nombre'      => 'required|unique:productos',
        'descripcion' => 'required',
        'precio'      => 'required|numeric',
    ]);

    // 2. Crear el producto (asegurando valores por defecto para lo que falte)
    \App\Models\Producto::create([
        'nombre'      => $request->nombre,
        'descripcion' => $request->descripcion,
        'precio'      => $request->precio,
        'stock'       => $request->stock ?? 0, // Si no tienes input de stock, pone 0
    ]);

    // 3. ¡IMPORTANTE! Redireccionar a la LISTA
    return redirect()->route('productos.index')->with('success', 'Producto guardado');


        // 3. Redirecciona con mensaje de éxito
        return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Producto $producto) 
    { 
        return view('productos.edit', compact('producto')); 
    }

    public function update(ProductoRequest $request, Producto $producto) 
    {
        // Asegúrate de que ProductoRequest también valide el 'stock'
        $producto->update($request->validated());
        
        event(new ProductoGuardado($producto, 'actualizado', auth()->user()));
        
        return redirect()->route('productos.index')->with('info', 'Producto actualizado');
    }

    public function destroy(Producto $producto)
    {
        event(new ProductoGuardado($producto, 'eliminado', auth()->user()));
        $producto->delete();
        
        return redirect()->route('productos.index')->with('info', 'Producto eliminado');
    }

    public function exportarCsv(Request $request) 
    {
        $filtro = $request->input('search', '');

        GenerarReporteCsv::dispatch(auth()->user(), $filtro)
            ->onQueue('reportes');

        return back()->with('info', '✅ El reporte se está generando. Recibirás un correo en breve.'); 
    }
}