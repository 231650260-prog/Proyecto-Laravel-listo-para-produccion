<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Carrito de Compras') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-black p-6 shadow-sm sm:rounded-lg">
                
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
                @endif

                @php 
                    $total = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito)); 
                @endphp

                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Producto</th>
                            <th class="border p-2">Precio</th>
                            <th class="border p-2">Cant.</th>
                            <th class="border p-2">Subtotal</th>
                            <th class="border p-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($carrito as $id => $item)
                        <tr>
                            <td class="border p-2">{{ $item['nombre'] }}</td>
                            <td class="border p-2">${{ number_format($item['precio'], 2) }}</td>
                            <td class="border p-2">
                                <form method="POST" action="{{ route('carrito.actualizar', $id) }}" class="flex gap-1">
                                    @csrf @method('PATCH')
                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="w-16 border rounded">
                                    <button class="bg-blue-500 text-black px-2 py-1 rounded text-xs">Actualizar Cantidad</button>
                                </form>
                            </td>
                            <td class="border p-2">${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                            <td class="border p-2">
                                <form method="POST" action="{{ route('carrito.eliminar', $id) }}">
                                    @csrf @method('DELETE')
                                    <button class="text-green-600">Quitar</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="p-4 text-center">El carrito está vacío.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4 flex justify-between items-center">
                    <span class="text-xl font-bold">Total: ${{ number_format($total, 2) }}</span>
                    <form method="POST" action="{{ route('carrito.vaciar') }}">
                        @csrf @method('DELETE')
                        <button class="bg-red-600 text-black px-4 py-2 rounded">Vaciar Carrito</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>