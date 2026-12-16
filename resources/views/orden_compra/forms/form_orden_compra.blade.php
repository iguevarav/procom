@php
    $isEdit = isset($orden);
    $rawLines = old('productos', $isEdit ? $orden->detalles->map(fn ($line) => [
        'producto_id' => $line->producto_id, 'cantidad' => $line->cantidad, 'precio_unitario' => $line->precio_unitario,
    ])->all() : []);
    $lines = collect(is_array($rawLines) ? $rawLines : [])->filter(fn ($line) => is_array($line) && is_scalar($line['producto_id'] ?? null) && is_scalar($line['cantidad'] ?? null) && is_scalar($line['precio_unitario'] ?? null))->values();
    $names = $productos->pluck('nombre', 'id');
    if ($isEdit) $names = $names->union($orden->detalles->mapWithKeys(fn ($line) => [$line->producto_id => $line->producto->nombre]));
@endphp
<form id="{{ $isEdit ? 'formActualizarOrdenCompra' : 'formRegistrarOrdenCompra' }}" method="POST"
      action="{{ $isEdit ? route('orden_compra.update', $orden->id) : route('orden_compra.store') }}" data-order-form>
    @csrf @if($isEdit) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-9">
            <x-card class="mb-4">
                <h2 class="card-title mb-1"><span class="section-number">1</span>Información de la compra</h2>
                <p class="text-secondary small mb-4 ms-0">Define el responsable, proveedor y motivo de la orden.</p>
                <div class="row">
                    <x-field class="col-md-6" name="empleado_id" id="empleado" label="Empleado responsable" :value="$orden->empleado_id ?? null" :options="$empleados->mapWithKeys(fn($item) => [$item->id => $item->nombre.($item->estado !== 'ACTIVO' ? ' (anulado)' : '')])" required />
                    <x-field class="col-md-6" name="proveedor_id" id="proveedor" label="Proveedor" :value="$orden->proveedor_id ?? null" :options="$proveedores->mapWithKeys(fn($item) => [$item->id => $item->razon_social.($item->estado !== 'ACTIVO' ? ' (anulado)' : '')])" required />
                    <x-field class="col-md-4" name="fecha_compra" label="Fecha de compra" type="date" :value="isset($orden) ? $orden->fecha_compra->format('Y-m-d') : now()->toDateString()" required />
                    <x-field class="col-md-8" name="motivo_compra" label="Motivo de la compra" :value="$orden->motivo_compra ?? ''" maxlength="255" placeholder="Ej. Reposición de materiales para oficina" required />
                </div>
            </x-card>
            <x-card :body="false">
                <div class="card-body">
                    <h2 class="card-title mb-1"><span class="section-number">2</span>Detalle de productos</h2>
                    <p class="text-secondary small mb-4">Selecciona los productos y las cantidades que necesitas.</p>
                    <div class="order-builder"><div class="row g-3 align-items-end">
                        <div class="col-md-5"><label for="productoSelect" class="form-label">Producto</label><select id="productoSelect" class="form-select" data-product-select><option value="">Seleccionar producto</option>@foreach($productos as $producto)<option value="{{ $producto->id }}" data-price="{{ $producto->costo }}">{{ $producto->nombre }}</option>@endforeach</select></div>
                        <div class="col-6 col-md-2"><label for="cantidadInput" class="form-label">Cantidad a agregar</label><input type="number" id="cantidadInput" min="1" max="2147483647" step="1" value="1" class="form-control" data-quantity></div>
                        <div class="col-6 col-md-3"><label for="precioInput" class="form-label">Costo unitario (S/)</label><input type="text" id="precioInput" readonly class="form-control" placeholder="0.00" data-price-display></div>
                        <div class="col-md-2"><x-button class="w-100" data-add-product icon="plus">Agregar</x-button></div>
                    </div><p class="text-danger small mt-2 mb-0" role="alert" aria-live="polite" data-order-error></p></div>
                </div>
                <div class="table-responsive"><table class="table table-vcenter card-table procom-table order-lines">
                    <thead><tr><th>Producto</th><th>Cantidad</th><th>Costo unitario (S/)</th><th>Subtotal (S/)</th><th></th></tr></thead>
                    <tbody data-order-lines>
                    @foreach($lines as $index => $line)
                    <tr><td><span class="record-name">{{ $names->get($line['producto_id'], 'Producto no disponible') }}</span><input type="hidden" data-field="producto_id" name="productos[{{ $index }}][producto_id]" value="{{ $line['producto_id'] }}"></td>
                    <td><input required class="form-control" type="number" min="1" max="2147483647" step="1" data-field="cantidad" name="productos[{{ $index }}][cantidad]" value="{{ $line['cantidad'] }}" aria-label="Cantidad"></td>
                    <td><input readonly class="form-control" data-field="precio_unitario" name="productos[{{ $index }}][precio_unitario]" value="{{ $line['precio_unitario'] }}" aria-label="Costo unitario"></td>
                    <td class="numeric fw-semibold" data-line-subtotal></td><td><button type="button" class="btn btn-outline-danger btn-sm" data-remove-product aria-label="Quitar producto">Quitar</button></td></tr>
                    @endforeach
                    </tbody>
                </table></div>
                <div class="text-center text-secondary small py-4" data-empty-order @if($lines->isNotEmpty()) hidden @endif><x-icon name="cart" class="me-1" />Agrega el primer producto a esta orden.</div>
                <div class="order-total"><div><div class="fw-semibold">Total de la orden</div><div class="text-secondary small mt-1">Importe de los productos seleccionados</div></div><strong>S/ <span data-order-total>0.00</span></strong></div>
            </x-card>
        </div>
        <div class="col-xl-3">
            <x-card title="Resumen de la orden" class="mb-4"><div class="detail-label">Documento</div><div class="detail-value mb-4">{{ $orden->numero_documento ?? 'Se asignará al registrar' }}</div><div class="detail-label">Estado</div><x-status :value="$orden->estado ?? 'pendiente'" /><hr><div class="order-notes">Revisa los datos antes de guardar. La orden quedará disponible para su aprobación.</div></x-card>
            <div class="px-1 order-notes"><x-icon name="shield" class="mb-2 text-primary" /><p>Los costos se comprueban al guardar. Una orden aprobada conserva sus datos y no se puede modificar.</p><p class="mb-0">La aprobación de una compra no modifica el stock.</p></div>
        </div>
    </div>
</form>
<x-form-actions :cancel="route('orden_compra.index')" :form="$isEdit ? 'formActualizarOrdenCompra' : 'formRegistrarOrdenCompra'" :label="$isEdit ? 'Guardar cambios' : 'Registrar orden'" />
@push('scripts')<script type="module" src="{{ asset('js/orden-compra.js') }}"></script>@endpush
