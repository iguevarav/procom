<x-layout :title="$orden->numero_documento" section="Órdenes de compra">
<x-page-header :title="$orden->numero_documento" eyebrow="DETALLE DE COMPRA" :description="$orden->motivo_compra"><x-button :href="route('orden_compra.index')" variant="secondary" icon="arrow-left">Volver a órdenes</x-button>@can('update',$orden)<x-button :href="route('orden_compra.edit',$orden->id)" icon="edit">Editar orden</x-button>@endcan</x-page-header>
<x-card :body="false">
<div class="card-body"><div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4"><div><div class="page-pretitle mb-2">PROCOM / COMPRAS</div><div class="order-document-title">Orden de compra</div></div><x-status :value="$orden->estado" /></div>
<div class="row g-4"><div class="col-md-4"><div class="detail-label">Proveedor</div><div class="detail-value">{{ $orden->proveedor->razon_social }}</div><div class="text-secondary small mt-1">RUC {{ $orden->proveedor->ruc }}</div></div><div class="col-md-4"><div class="detail-label">Responsable</div><div class="detail-value">{{ $orden->empleado->nombre }}</div></div><div class="col-md-4"><div class="detail-label">Fecha de compra</div><div class="detail-value">{{ $orden->fecha_compra->format('d/m/Y') }}</div></div></div>
</div>
<x-table :numeric="[1,2,3]" :headers="['Producto','Cantidad','Costo unitario','Subtotal']">
@foreach($orden->detalles as $detalle)<tr><td><div class="record-name">{{ $detalle->producto->nombre }}</div></td><td class="numeric">{{ $detalle->cantidad }}</td><td class="numeric">S/ {{ number_format($detalle->precio_unitario,2) }}</td><td class="numeric fw-semibold">S/ {{ number_format($detalle->subtotal,2) }}</td></tr>@endforeach
</x-table>
<div class="order-total"><span class="fw-semibold">Total de la orden</span><strong>S/ {{ number_format($orden->subtotal,2) }}</strong></div>
@if($orden->aprobado_en)<div class="card-footer text-secondary small"><x-icon name="check" class="text-success me-1" />Aprobado por <strong class="text-dark">{{ $orden->aprobador?->name ?? 'Usuario no disponible' }}</strong> el {{ $orden->aprobado_en->format('d/m/Y H:i') }}.</div>@elseif($orden->estado === 'aprobado')<div class="card-footer text-secondary small">Orden aprobada antes de incorporar el registro de aprobaciones.</div>@endif
</x-card>
</x-layout>
