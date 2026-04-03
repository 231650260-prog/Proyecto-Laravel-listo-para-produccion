
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard - Práctica 19') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-400">
                <h3 class="font-bold text-lg text-gray-700 mb-4">⭐ Mis Favoritos</h3>
                <div class="bg-yellow-50 p-4 rounded">
                    @livewire('contador-favoritos')
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                <h3 class="font-bold text-lg text-gray-700 mb-4">🔍 Buscador de Productos</h3>
                @livewire('buscador-productos')
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                <h3 class="font-bold text-lg text-gray-700 mb-4">📩 Formulario de Contacto</h3>
                <div class="bg-gray-50 p-4 rounded">
                    @livewire('formulario-contacto')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>