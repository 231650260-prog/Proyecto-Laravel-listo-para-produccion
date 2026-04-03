<!DOCTYPE html>
<html>
<head>
    <title>Reporte Listo</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1 style="color: #1c5cca;">Tu reporte de productos ya se generó.</h1>
    <p>El proceso en segundo plano ha finalizado con éxito.</p>
    
    <div style="margin-top: 20px;">
        <a href="{{ $url }}" style="background: #4a5568; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            Descargar Reporte CSV
        </a>
    </div>

    <p style="margin-top: 30px; font-size: 12px; color: #718096;">
        Este correo fue enviado automáticamente por el sistema de colas de Laravel.
    </p>
</body>
</html>