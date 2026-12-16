<x-table :numeric="[4]" :headers="['Orden','Responsable','Proveedor','Fecha','Total','Estado','Acciones']" :empty="$ordenes->isEmpty()" id="table_orden_compra" icon="cart" empty-title="No hay órdenes para mostrar" empty-description="Registra una nueva compra o ajusta el término de búsqueda.">
@foreach($ordenes as $orden)<tr>
<td><a href="{{ route('orden_compra.show',$orden->id) }}" class="record-name text-decoration-none">{{ $orden->numero_documento }}</a><div class="record-id mt-1">Orden de compra</div></td>
<td>{{ $orden->empleado->nombre }}</td><td>{{ $orden->proveedor->razon_social }}</td><td class="text-secondary">{{ $orden->fecha_compra->format('d/m/Y') }}</td><td class="numeric fw-semibold">S/ {{ number_format($orden->subtotal,2) }}</td><td><x-status :value="$orden->estado" /></td>
<td><div class="row-actions">
@can('update',$orden)<x-button :href="route('orden_compra.edit',$orden->id)" variant="secondary" size="sm" icon="edit">Editar</x-button>@endcan
<x-button :href="route('orden_compra.show',$orden->id)" variant="secondary" size="sm" icon="eye">Ver</x-button>
@can('approve',$orden)<form method="POST" action="{{ route('orden_compra.set_estado',$orden->id) }}" class="d-inline" data-confirm="¿Aprobar esta orden? Después no podrás modificarla.">@csrf<x-button type="submit" variant="success" size="sm" icon="check">Aprobar</x-button></form>@endcan
@can('delete',$orden)<x-delete-button :action="route('orden_compra.destroy',$orden->id)" label="Eliminar" message="¿Eliminar esta orden pendiente y sus detalles?" />@endcan
</div></td></tr>@endforeach
</x-table>
