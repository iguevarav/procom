@php($record = $producto ?? null)
<div class="row g-4">
<div class="col-lg-8">
<form id="{{ $record ? 'formActualizarProducto' : 'formRegistrarProducto' }}" action="{{ $record ? route('productos.update',$record->id) : route('productos.store') }}" method="POST">
@csrf @if($record) @method('PUT') @endif
<x-card title="Información del producto" description="Datos que identifican el producto en tu catálogo." class="mb-4">
<div class="row">
<x-field class="col-12" name="nombre" label="Nombre del producto" :value="$record?->nombre" required maxlength="255" placeholder="Ej. Papel bond A4 de 75 g" />
<x-field class="col-12" name="descripcion" type="textarea" label="Descripción" :value="$record?->descripcion" maxlength="255" placeholder="Especificaciones o características adicionales" help="Opcional. Ayuda a identificar la presentación del producto." />
<x-field class="col-md-6" name="id_categoria" label="Categoría" :value="$record?->id_categoria" :options="$categorias->pluck('descripcion','id')" required />
<x-field class="col-md-6" name="id_marca" label="Marca" :value="$record?->id_marca" :options="$marcas->pluck('descripcion','id')" required />
</div>
</x-card>
<x-card title="Precios y disponibilidad" description="Define los importes y las existencias actuales.">
<div class="row">
<x-field class="col-md-6" name="costo" label="Costo de compra (S/)" type="number" :value="$record?->costo" min="0" max="999999.99" step="0.01" required placeholder="0.00" />
<x-field class="col-md-6" name="precio" label="Precio de venta (S/)" type="number" :value="$record?->precio" min="0" max="999999.99" step="0.01" required placeholder="0.00" />
<x-field class="col-md-6" name="stock" label="Stock disponible" type="number" :value="$record?->stock ?? 0" min="0" max="2147483647" step="1" required />
<x-field class="col-md-6" name="id_unidad" label="Unidad de medida" :value="$record?->id_unidad" :options="$unidades->pluck('descripcion','id')" required />
</div>
</x-card>
</form>
<x-form-actions :cancel="route('productos.index')" :form="$record ? 'formActualizarProducto' : 'formRegistrarProducto'" :label="$record ? 'Guardar cambios' : 'Registrar producto'" />
</div>
<div class="col-lg-4"><x-card title="Un catálogo bien organizado"><div class="d-flex gap-3 mb-4"><span class="stat-icon stat-blue"><x-icon name="box" /></span><p class="order-notes mb-0">Usa nombres claros para que tu equipo encuentre cada producto con facilidad.</p></div><hr><div class="order-notes"><p><strong class="text-dark">Costo y precio</strong><br>El costo se utiliza al agregar el producto a una orden de compra. El precio corresponde a su valor de venta.</p><p class="mb-0"><strong class="text-dark">Existencias</strong><br>El stock se administra por separado de la aprobación de compras.</p></div></x-card></div>
</div>
