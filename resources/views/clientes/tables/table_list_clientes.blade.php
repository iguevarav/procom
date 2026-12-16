<x-table :headers="['Cliente','Documento','Contacto','Dirección','Estado','Acciones']" :empty="$cliente->isEmpty()" id="table_clientes" icon="users" empty-title="No hay clientes para mostrar">
@foreach($cliente as $itemcliente)<tr><td><div class="record-cell"><span class="record-avatar"><x-icon name="users" /></span><div><div class="record-name">{{ $itemcliente->nombre }}</div><div class="record-id">#{{ str_pad($itemcliente->id,4,'0',STR_PAD_LEFT) }}</div></div></div></td>
<td>{{ $itemcliente->numero_documento }}<div class="text-secondary mt-1">{{ $itemcliente->tipo_documento->descripcion }}</div></td>
<td><div>{{ $itemcliente->email }}</div><div class="text-secondary mt-1">{{ $itemcliente->telefono }}</div></td><td class="text-secondary">{{ Str::limit($itemcliente->direccion,35) }}</td><td><x-status :value="$itemcliente->estado" /></td>
<td><div class="row-actions"><x-button :href="route('clientes.edit',$itemcliente->id)" variant="secondary" size="sm" icon="edit">Editar</x-button><x-delete-button :action="route('clientes.destroy',$itemcliente->id)" /></div></td></tr>@endforeach
</x-table>
