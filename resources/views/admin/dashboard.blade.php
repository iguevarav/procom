<x-layout title="Resumen general" section="Vista general">
<x-page-header title="Resumen general" eyebrow="TU OPERACIÓN, DE UN VISTAZO" description="El estado de tus compras y tu catálogo, en un solo lugar."><x-button :href="route('orden_compra.create')" icon="plus">Nueva orden de compra</x-button></x-page-header>
<div class="row g-3 mb-4">
<div class="col-sm-6 col-xl-3"><x-stat label="Compras aprobadas del mes" :value="'S/ '.number_format($stats['monthly_total'],2)" icon="chart" hint="Según la fecha de compra" color="blue" /></div>
<div class="col-sm-6 col-xl-3"><x-stat label="Órdenes pendientes" :value="$stats['pending']" icon="clock" hint="Por revisar y aprobar" color="yellow" /></div>
<div class="col-sm-6 col-xl-3"><x-stat label="Productos activos" :value="$stats['products']" icon="box" hint="Disponibles en el catálogo" color="purple" /></div>
<div class="col-sm-6 col-xl-3"><x-stat label="Proveedores activos" :value="$stats['suppliers']" icon="truck" hint="Tu red de abastecimiento" color="green" /></div>
</div>
<div class="dashboard-hero mb-4"><div><h2>Cada compra, bajo control.</h2><p>Consulta tus órdenes, revisa sus estados y mantén tu equipo al día.</p></div><x-button :href="route('orden_compra.index')" variant="secondary" icon="arrow-right">Ver todas las órdenes</x-button></div>
<div class="row g-4">
<div class="col-xl-8">
<x-card title="Órdenes recientes" description="Las últimas órdenes registradas por tu equipo." :body="false" class="mb-4">
<x-table :numeric="[3]" :headers="['Orden','Proveedor','Fecha','Total','Estado','']" :empty="$recentOrders->isEmpty()" icon="cart" empty-title="Tu primera compra comienza aquí" empty-description="Registra una orden para ver la actividad de tu equipo.">
@foreach($recentOrders as $order)<tr><td><a href="{{ route('orden_compra.show',$order->id) }}" class="record-name text-decoration-none">{{ $order->numero_documento }}</a><div class="text-secondary mt-1">{{ $order->empleado->nombre }}</div></td><td>{{ Str::limit($order->proveedor->razon_social,25) }}</td><td class="text-secondary">{{ $order->fecha_compra->format('d/m/Y') }}</td><td class="numeric fw-semibold">S/ {{ number_format($order->subtotal,2) }}</td><td><x-status :value="$order->estado" /></td><td><a href="{{ route('orden_compra.show',$order->id) }}" class="btn btn-ghost-secondary btn-sm" aria-label="Ver {{ $order->numero_documento }}"><x-icon name="arrow-right" /></a></td></tr>@endforeach
</x-table>
</x-card>
<x-card title="Disponibilidad para revisar" description="Productos activos con stock de hasta 5 unidades." :body="false">
<x-table :numeric="[1]" :headers="['Producto','Stock actual','Unidad']" :empty="$lowStock->isEmpty()" empty-title="Sin productos con stock de hasta 5 unidades" empty-description="Consulta el catálogo para revisar todas las existencias.">
@foreach($lowStock as $product)<tr><td><a href="{{ route('productos.edit',$product->id) }}" class="record-name text-decoration-none">{{ $product->nombre }}</a></td><td class="numeric"><span class="status-badge status-yellow">{{ $product->stock }}</span></td><td class="text-secondary">{{ $product->unidad->descripcion }}</td></tr>@endforeach
</x-table>
</x-card>
</div>
<div class="col-xl-4">
<x-card title="Accesos rápidos" class="mb-4">
<a class="quick-link" href="{{ route('orden_compra.create') }}"><span class="stat-icon stat-blue"><x-icon name="cart" /></span><span><strong>Nueva orden</strong><small>Prepara tu próxima compra</small></span><x-icon name="chevron-right" /></a>
<a class="quick-link" href="{{ route('productos.create') }}"><span class="stat-icon stat-purple"><x-icon name="box" /></span><span><strong>Agregar producto</strong><small>Haz crecer tu catálogo</small></span><x-icon name="chevron-right" /></a>
<a class="quick-link" href="{{ route('proveedores.create') }}"><span class="stat-icon stat-green"><x-icon name="truck" /></span><span><strong>Nuevo proveedor</strong><small>Amplía tu red de abastecimiento</small></span><x-icon name="chevron-right" /></a>
</x-card>
<x-card title="Estado de compras" description="Distribución de todas las órdenes registradas.">
@php($totalOrders = $stats['pending'] + $stats['approved'])
<div class="d-flex justify-content-between mb-2 small"><span class="text-secondary">Aprobadas</span><strong>{{ $stats['approved'] }}</strong></div>
<div class="progress progress-sm mb-4"><div class="progress-bar bg-green" role="progressbar" style="width:{{ $totalOrders ? round($stats['approved'] / $totalOrders * 100) : 0 }}%" aria-label="Porcentaje de órdenes aprobadas" aria-valuenow="{{ $totalOrders ? round($stats['approved'] / $totalOrders * 100) : 0 }}" aria-valuemin="0" aria-valuemax="100"></div></div>
<div class="d-flex justify-content-between align-items-center"><x-status value="pendiente" /><strong class="small">{{ $stats['pending'] }}</strong></div>
<p class="text-secondary small mt-4 mb-0">{{ $totalOrders ? 'Revisa las órdenes pendientes para continuar con tus compras.' : 'Aquí verás el avance cuando registres tu primera orden.' }}</p>
</x-card>
</div>
</div>
</x-layout>
