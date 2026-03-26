@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Perfil del Usuario</h4>
                </div>
                <div class="card-body">
                    <p><strong>ID:</strong> {{ $usuario->id }}</p>
                    <hr>
                    <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
                    <hr>
                    <p><strong>Email:</strong> {{ $usuario->email }}</p>
                    <hr>
                    <p><strong>Fecha de registro:</strong> {{ $usuario->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver al listado</a>
                    <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">Ir a editar</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection