<?php

namespace App\Jobs;

use App\Models\Producto;
use App\Mail\ReporteListo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;

class GenerarReporteCsv implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public $usuario, public $filtro = '') {}

    public function handle(): void
    {
        // 1. Crear el contenido CSV
        $productos = Producto::all();
        $contenido = "ID,Nombre,Precio,Stock\n";
        foreach ($productos as $p) {
            $contenido .= "{$p->id},{$p->nombre},{$p->precio},{$p->stock}\n";
        }

        // 2. Definir nombre y ruta en la carpeta PUBLIC
        $nombreArchivo = 'reporte_' . time() . '.csv';
        $rutaCarpeta = public_path('reportes');

        // 3. Crear carpeta si no existe
        if (!File::exists($rutaCarpeta)) {
            File::makeDirectory($rutaCarpeta, 0777, true);
        }

        // 4. Guardar archivo
        File::put($rutaCarpeta . '/' . $nombreArchivo, $contenido);

        // 5. Enviar correo
        try {
            Mail::to($this->usuario->email)->send(new ReporteListo($nombreArchivo));
        } catch (\Exception $e) {
            // Si el mail falla, el archivo ya está guardado
        }
    }
}