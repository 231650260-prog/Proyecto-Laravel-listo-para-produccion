<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lista de Productos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('info'))
                <div style="background-color: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 1rem; margin-bottom: 1rem; border-radius: 0.375rem;">
                    {{ session('info') }}
                </div>
            @endif

            <div class="mb-4 flex space-x-4">
                <a href="{{ route('productos.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Crear Producto
                </a>

                <form action="{{ route('reportes.csv') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded">
                        📥 Exportar Productos (CSV)
                    </button>
                </form>
            </div>
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <table class="min-w-full border text-center">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2">Nombre</th>
                            <th class="border px-4 py-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                        <tr>
                            <td class="border px-4 py-2 font-medium">{{ $producto->nombre }}</td>
                            <td class="border px-4 py-2">
                                <div class="flex justify-center items-center space-x-4">
                                    <a href="{{ route('productos.edit', $producto) }}" class="text-blue-600 font-bold hover:underline">Editar</a>
                                    
                                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Eliminar producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-bold hover:underline">Eliminar</button>
                                    </form>

                                    <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-black font-bold py-1 px-3 rounded text-xs shadow-sm">
                                            Añadir al Carrito
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>