<x-layout title="Productos" section="Inventario">
<x-page-header title="Productos" eyebrow="INVENTARIO" description="Organiza tu catálogo, precios y disponibilidad."><x-button :href="route('productos.create')" icon="plus">Nuevo producto</x-button></x-page-header>
<x-card :body="false">
<div class="list-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3"><div><h2 class="card-title mb-1">Catálogo de productos</h2><span class="text-secondary small">{{ $producto->total() }} {{ $producto->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}</span></div><x-search :action="route('productos.buscar')" placeholder="Buscar por nombre…" /></div>
@include('productos.tables.table_list_productos')
<x-pagination :records="$producto" />
</x-card>
</x-layout>
