<div>
    <input wire:model.live='busqueda' type='text' placeholder='Buscar...' class="border p-2" />
    @foreach($productos as $p)
        <div class="p-1 border-b">{{ $p->nombre }} — ${{ $p->precio }}</div>
    @endforeach
    @if(!$productos->count() && $busqueda)
        <p class="text-red-500">Sin resultados para {{ $busqueda }}</p>
    @endif
</div>