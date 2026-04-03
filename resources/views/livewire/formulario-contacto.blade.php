<div class="p-6 bg-white shadow rounded-lg">
    @if($enviado)
        <div class="p-4 mb-4 text-green-700 bg-green-100 rounded">
            ¡Mensaje enviado con éxito!
        </div>
    @endif

    <form wire:submit.prevent="enviar" class="space-y-4">
        <div>
            <label class="block font-medium text-gray-700">Nombre:</label>
            <input type="text" wire:model.live="nombre" 
                   class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500">
            @error('nombre') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium text-gray-700">Email:</label>
            <input type="email" wire:model.live="email" 
                   class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500">
            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium text-gray-700">Mensaje:</label>
            <textarea wire:model.live="mensaje" 
                      class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500"></textarea>
            @error('mensaje') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <button type="submit" 
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Enviar Mensaje
        </button>
    </form>
</div>