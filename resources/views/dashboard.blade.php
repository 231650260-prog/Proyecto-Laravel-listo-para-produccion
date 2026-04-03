<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Control Dinámico') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100"> <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-8"> <section class="border-b pb-4">
                    <h3 class="font-bold text-lg mb-2 text-blue-600">⭐ Contador de Favoritos</h3>
                    @livewire('contador-favoritos')
                </section>

                <section class="border-b pb-4">
                    <h3 class="font-bold text-lg mb-2 text-blue-600">🔍 Buscador de Productos</h3>
                    @livewire('buscador-productos')
                </section>

                <section>
                    <h3 class="font-bold text-lg mb-2 text-blue-600">📩 Formulario de Contacto</h3>
                    @livewire('formulario-contacto')
                </section>

            </div>
        </div>
    </div>
</x-app-layout>