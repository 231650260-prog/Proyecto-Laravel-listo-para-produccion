@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Detalles del Usuario</h4>
                </div>
                <div class="card-body">
                    <p><strong>ID:</strong> {{ $usuario->id }}</p>
                    <hr>
                    <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
                    <hr>
                    <p><strong>Email:</strong> {{ $usuario->email }}</p>
                    <hr>
                    <p><strong>Registrado el:</strong> {{ $usuario->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
                    <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">Editar Datos</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection