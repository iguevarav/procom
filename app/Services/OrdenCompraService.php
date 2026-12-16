<?php

namespace App\Services;

use App\Models\Empleado;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class OrdenCompraService
{
    public function create(array $data): OrdenCompra
    {
        return DB::transaction(function () use ($data) {
            [$attributes, $lines] = $this->prepare($data);
            $sequence = DB::table('document_sequences')->where('name', 'orden_compra')->lockForUpdate()->firstOrFail();
            $next = $sequence->last_number + 1;
            DB::table('document_sequences')->where('name', 'orden_compra')->update(['last_number' => $next]);
            $orden = OrdenCompra::create($attributes + [
                'numero_documento' => 'OC-'.str_pad((string) $next, 6, '0', STR_PAD_LEFT),
                'estado' => 'pendiente',
            ]);
            $orden->detalles()->createMany($lines);

            return $orden;
        }, 3);
    }

    public function update(int $id, array $data, User $user): OrdenCompra
    {
        return DB::transaction(function () use ($id, $data, $user) {
            $orden = OrdenCompra::lockForUpdate()->findOrFail($id);
            Gate::forUser($user)->authorize('update', $orden);
            [$attributes, $lines] = $this->prepare($data, $orden);
            $orden->update($attributes);
            $orden->detalles()->delete();
            $orden->detalles()->createMany($lines);

            return $orden;
        }, 3);
    }

    public function approve(int $id, User $user): void
    {
        DB::transaction(function () use ($id, $user) {
            $orden = OrdenCompra::lockForUpdate()->findOrFail($id);
            Gate::forUser($user)->authorize('approve', $orden);
            $orden->estado = 'aprobado';
            $orden->aprobado_por = $user->id;
            $orden->aprobado_en = now();
            $orden->save();
        }, 3);
    }

    public function delete(int $id, User $user): void
    {
        DB::transaction(function () use ($id, $user) {
            $orden = OrdenCompra::lockForUpdate()->findOrFail($id);
            Gate::forUser($user)->authorize('delete', $orden);
            $orden->delete(); // Details cascade within the same transaction.
        }, 3);
    }

    private function prepare(array $data, ?OrdenCompra $orden = null): array
    {
        foreach ([['empleado_id', Empleado::class], ['proveedor_id', Proveedor::class]] as [$key, $model]) {
            $record = $model::lockForUpdate()->find($data[$key]);
            if (! $record || ($record->estado !== 'ACTIVO' && (int) $orden?->$key !== (int) $record->id)) {
                throw ValidationException::withMessages([$key => 'Seleccione un registro activo.']);
            }
        }
        $previous = $orden?->detalles()->get()->keyBy('producto_id') ?? collect();
        $products = Producto::whereIn('id', array_column($data['productos'], 'producto_id'))
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $total = 0;
        $lines = [];
        foreach ($data['productos'] as $index => $line) {
            $product = $products->get($line['producto_id']);
            $oldLine = $previous->get($line['producto_id']);
            if (! $product || ($product->estado !== 'ACTIVO' && ! $oldLine)) {
                throw ValidationException::withMessages(["productos.{$index}.producto_id" => 'Seleccione un producto activo.']);
            }
            try {
                $unitCents = Money::cents($line['precio_unitario']);
                $keepsHistoricalPrice = $oldLine && $unitCents === Money::cents($oldLine->precio_unitario);
                if (! $keepsHistoricalPrice && $unitCents !== Money::cents($product->costo)) {
                    throw ValidationException::withMessages(["productos.{$index}.precio_unitario" => 'El costo cambió. Vuelva a seleccionar el producto.']);
                }
            } catch (InvalidArgumentException $exception) {
                throw ValidationException::withMessages(["productos.{$index}.precio_unitario" => 'Revise el costo del producto: debe ser positivo o cero y tener hasta dos decimales.']);
            }
            $quantity = (int) $line['cantidad'];
            if ($unitCents > 0 && $quantity > intdiv(Money::MAX_CENTS, $unitCents)) {
                throw ValidationException::withMessages(["productos.{$index}.cantidad" => 'El subtotal excede el importe permitido.']);
            }
            $subtotal = $quantity * $unitCents;
            $total += $subtotal;
            if ($total > Money::MAX_CENTS) {
                throw ValidationException::withMessages(['productos' => 'El total excede el importe permitido.']);
            }
            $lines[] = [
                'producto_id' => $product->id,
                'cantidad' => $quantity,
                'precio_unitario' => Money::decimal($unitCents),
                'subtotal' => Money::decimal($subtotal),
            ];
        }

        return [[
            'empleado_id' => $data['empleado_id'],
            'proveedor_id' => $data['proveedor_id'],
            'fecha_compra' => $data['fecha_compra'],
            'motivo_compra' => $data['motivo_compra'],
            'subtotal' => Money::decimal($total),
        ], $lines];
    }
}
