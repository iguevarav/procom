<x-table :numeric="[3,4,5]" :headers="['Producto','Categoría / Marca','Unidad','Costo','Precio','Stock','Estado','Acciones']" :empty="$producto->isEmpty()" id="table_productos" empty-title="Tu catálogo empieza aquí" empty-description="Registra un producto o ajusta la búsqueda para encontrarlo.">
@foreach($producto as $itemproducto)
<tr>
<td><div class="record-cell"><span class="record-avatar"><x-icon name="box" /></span><div><div class="record-name">{{ $itemproducto->nombre }}</div><div class="record-id">#{{ str_pad($itemproducto->id,5,'0',STR_PAD_LEFT) }}@if($itemproducto->descripcion) · {{ Str::limit($itemproducto->descripcion,38) }}@endif</div></div></div></td>
<td><div>{{ $itemproducto->categoria->descripcion }}</div><div class="text-secondary mt-1">{{ $itemproducto->marca->descripcion }}</div></td>
<td class="text-secondary">{{ $itemproducto->unidad->descripcion }}</td>
<td class="numeric">S/ {{ number_format($itemproducto->costo,2) }}</td>
<td class="numeric fw-semibold">S/ {{ number_format($itemproducto->precio,2) }}</td>
<td class="numeric"><span class="status-badge {{ $itemproducto->stock <= 5 ? 'status-yellow' : 'status-secondary' }}">{{ $itemproducto->stock }}</span></td>
<td><x-status :value="$itemproducto->estado" /></td>
<td><div class="row-actions"><x-button :href="route('productos.edit',$itemproducto->id)" variant="secondary" size="sm" icon="edit">Editar</x-button><x-delete-button :action="route('productos.destroy',$itemproducto->id)" /></div></td>
</tr>
@endforeach
</x-table>
