<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('productos.update', $producto) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <x-label for="nombre" :value="__('Nombre del Producto')" />
                        <x-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre', $producto->nombre)" required />
                    </div>

                    <div class="mb-4">
                        <x-label for="descripcion" :value="__('Descripción')" />
                        <textarea name="descripcion" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('descripcion', $producto->descripcion) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <x-label for="precio" :value="__('Precio')" />
                        <x-input id="precio" class="block mt-1 w-full" type="number" step="0.01" name="precio" :value="old('precio', $producto->precio)" required />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button class="ml-4 bg-green-600">
                            {{ __('Actualizar Producto') }}
                        </x-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>