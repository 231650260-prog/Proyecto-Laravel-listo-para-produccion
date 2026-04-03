<div class="p-4 bg-white shadow rounded-lg mb-4">
    <div class="flex items-center space-x-4">
        <div class="text-lg font-bold">
            ⭐ Favoritos: <span class="text-blue-600">{{ $total }}</span>
        </div>

        <button 
            wire:click="toggleFavorito(1)" 
            class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500 rounded text-sm font-semibold transition"
        >
             Agregar/Quitar Producto #1
        </button>
    </div>

    
</div>