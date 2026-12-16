<?php

use App\Models\Cargo;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Marca;
use App\Models\OrdenCompra;
use App\Models\OrdenCompraDetalle;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Tipo_Documento;
use App\Models\Tipo_Proveedor;
use App\Models\Unidad;
use App\Models\User;
use App\Services\OrdenCompraService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->operator = User::factory()->create();
    $this->admin = User::factory()->create();
    $this->admin->role = User::ROLE_ADMIN;
    $this->admin->save();
    $this->documentType = Tipo_Documento::create(['descripcion' => 'DNI', 'estado' => 'ACTIVO']);
    $this->supplierType = Tipo_Proveedor::create(['descripcion' => 'LOCAL', 'estado' => 'ACTIVO']);
    $this->cargo = Cargo::create(['descripcion' => 'Compras', 'estado' => 'ACTIVO']);
    $this->employee = Empleado::create([
        'nombre' => 'Ana Compras', 'tipo_documento_id' => $this->documentType->id,
        'cargo_id' => $this->cargo->id, 'numero_documento' => '12345678',
        'telefono' => '999888777', 'direccion' => 'Oficina', 'fecha_nacimiento' => '1990-01-01',
        'salario' => '1000.00', 'estado' => 'ACTIVO',
    ]);
    $this->supplier = Proveedor::create([
        'razon_social' => 'Proveedor Uno', 'ruc' => '20123456789', 'tipo_proveedor_id' => $this->supplierType->id,
        'telefono' => '999888777', 'email' => 'proveedor@example.test', 'direccion' => 'Almacén', 'estado' => 'ACTIVO',
    ]);
    $this->category = Categoria::create(['descripcion' => 'Materiales', 'estado' => 'ACTIVO']);
    $this->brand = Marca::create(['descripcion' => 'Marca Uno', 'estado' => 'ACTIVO']);
    $this->unit = Unidad::create(['descripcion' => 'Unidad', 'estado' => 'ACTIVO']);
    $this->productData = [
        'nombre' => 'Producto Uno', 'descripcion' => 'Descripción', 'id_categoria' => $this->category->id,
        'id_marca' => $this->brand->id, 'id_unidad' => $this->unit->id, 'costo' => '0.10',
        'precio' => '0.20', 'stock' => 0, 'estado' => 'ACTIVO',
    ];
    $this->product = Producto::create($this->productData);
    $this->payload = [
        'empleado_id' => $this->employee->id, 'proveedor_id' => $this->supplier->id,
        'fecha_compra' => '2026-12-16', 'motivo_compra' => 'Reposición',
        'productos' => [['producto_id' => $this->product->id, 'cantidad' => 3, 'precio_unitario' => '0.10']],
    ];
    $this->service = app(OrdenCompraService::class);
});

it('requires authentication for every business route', function () {
    $prefixes = ['dashboard', 'home', 'productos', 'categorias', 'marcas', 'unidades', 'clientes', 'cargos', 'empleados', 'proveedores', 'orden_compra'];
    $count = 0;
    foreach (Route::getRoutes() as $route) {
        if (! in_array(explode('/', $route->uri())[0], $prefixes, true)) {
            continue;
        }
        $uri = preg_replace('/\{[^}]+\}/', '1', $route->uri());
        $method = $route->methods()[0];
        $this->call($method, '/'.$uri)->assertRedirect(route('login'));
        $count++;
    }
    expect($count)->toBeGreaterThan(50);
});

it('disables public registration and does not show its link', function () {
    $this->get('/register')->assertNotFound();
    $this->post('/register', ['email' => 'outsider@example.test'])->assertNotFound();
    $this->get('/login')->assertOk()->assertDontSee('href="'.url('/register').'"', false);
});

it('keeps new accounts as operators and prevents mass assignment of role', function () {
    $user = User::create(['name' => 'Operador', 'email' => 'nuevo@example.test', 'password' => 'password-for-tests', 'role' => User::ROLE_ADMIN]);
    expect($user->fresh()->role)->toBe(User::ROLE_OPERATOR);
});

it('creates orders with exact totals and a persistent document sequence', function () {
    $this->actingAs($this->operator)->post(route('orden_compra.store'), $this->payload)->assertRedirect(route('orden_compra.index'));
    $order = OrdenCompra::firstOrFail();
    expect($order->subtotal)->toBe('0.30')->and($order->numero_documento)->toBe('OC-000001');
    expect($order->detalles->first()->subtotal)->toBe('0.30');
    $this->delete(route('orden_compra.destroy', $order->id))->assertRedirect();
    $this->post(route('orden_compra.store'), $this->payload)->assertRedirect();
    expect(OrdenCompra::firstOrFail()->numero_documento)->toBe('OC-000002');
});

it('rolls back the header details and sequence when an insert fails', function () {
    $second = Producto::create(array_replace($this->productData, ['nombre' => 'Segundo']));
    $payload = $this->payload;
    $payload['productos'][] = ['producto_id' => $second->id, 'cantidad' => 1, 'precio_unitario' => '0.10'];
    $event = 'eloquent.creating: '.OrdenCompraDetalle::class;
    Event::listen($event, function ($detail) use ($second) {
        if ($detail->producto_id === $second->id) {
            throw new RuntimeException('Simulated detail insert failure');
        }
    });
    try {
        expect(fn () => $this->service->create($payload))->toThrow(RuntimeException::class);
    } finally {
        Event::forget($event);
    }
    expect(OrdenCompra::count())->toBe(0)->and(OrdenCompraDetalle::count())->toBe(0);
    expect((int) DB::table('document_sequences')->value('last_number'))->toBe(0);
});

it('restores the original header and lines after an update fails', function () {
    $order = $this->service->create($this->payload);
    $detailId = $order->detalles->first()->id;
    $payload = $this->payload;
    $payload['motivo_compra'] = 'Cambio que debe revertirse';
    $payload['productos'][0]['cantidad'] = 5;
    $event = 'eloquent.creating: '.OrdenCompraDetalle::class;
    Event::listen($event, fn () => throw new RuntimeException('Simulated replacement failure'));
    try {
        expect(fn () => $this->service->update($order->id, $payload, $this->operator))->toThrow(RuntimeException::class);
    } finally {
        Event::forget($event);
    }
    expect($order->fresh()->motivo_compra)->toBe('Reposición')->and($order->fresh()->subtotal)->toBe('0.30');
    expect($order->fresh()->detalles->first()->id)->toBe($detailId);
});

it('restores the order and cascading details if deletion fails', function () {
    $order = $this->service->create($this->payload);
    $event = 'eloquent.deleted: '.OrdenCompra::class;
    Event::listen($event, fn () => throw new RuntimeException('Simulated deletion failure'));
    try {
        expect(fn () => $this->service->delete($order->id, $this->operator))->toThrow(RuntimeException::class);
    } finally {
        Event::forget($event);
    }
    expect(OrdenCompra::count())->toBe(1)->and(OrdenCompraDetalle::count())->toBe(1);
});

it('allows only administrators to approve and records the approval', function () {
    $order = $this->service->create($this->payload);
    $this->actingAs($this->operator)->post(route('orden_compra.set_estado', $order->id))->assertForbidden();
    expect($order->fresh()->estado)->toBe('pendiente')->and($order->fresh()->aprobado_por)->toBeNull();
    $this->actingAs($this->admin)->post(route('orden_compra.set_estado', $order->id))->assertRedirect();
    expect($order->fresh()->estado)->toBe('aprobado')->and($order->fresh()->aprobado_por)->toBe($this->admin->id);
    expect($order->fresh()->aprobado_en)->not->toBeNull();
    $this->post(route('orden_compra.set_estado', $order->id))->assertForbidden();
});

it('blocks edits and deletion after approval even for administrators', function () {
    $order = $this->service->create($this->payload);
    $this->service->approve($order->id, $this->admin);
    foreach ([$this->operator, $this->admin] as $user) {
        $this->actingAs($user)->get(route('orden_compra.edit', $order->id))->assertForbidden();
        $this->put(route('orden_compra.update', $order->id), $this->payload)->assertForbidden();
        $this->delete(route('orden_compra.destroy', $order->id))->assertForbidden();
    }
    expect($order->fresh()->subtotal)->toBe('0.30')->and($order->fresh()->detalles->count())->toBe(1);
});

it('checks permissions against fresh state inside the transaction', function () {
    $order = $this->service->create($this->payload);
    expect($this->operator->can('update', $order))->toBeTrue();
    $this->service->approve($order->id, $this->admin);
    expect(fn () => $this->service->update($order->id, $this->payload, $this->operator))
        ->toThrow(Illuminate\Auth\Access\AuthorizationException::class);
});

it('rejects manipulated prices fractional quantities and duplicate products', function () {
    $this->actingAs($this->operator);
    $payload = $this->payload;
    $payload['productos'][0]['precio_unitario'] = '0.01';
    $this->postJson(route('orden_compra.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('productos.0.precio_unitario');
    $payload = $this->payload;
    $payload['productos'][0]['cantidad'] = '1.5';
    $this->postJson(route('orden_compra.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('productos.0.cantidad');
    $payload = $this->payload;
    $payload['productos'][] = $payload['productos'][0];
    $this->postJson(route('orden_compra.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('productos.0.producto_id');
    expect(OrdenCompra::count())->toBe(0);
});

it('rejects totals outside database precision without partial persistence', function () {
    $this->product->update(['costo' => '999999.99']);
    $payload = $this->payload;
    $payload['productos'][0] = ['producto_id' => $this->product->id, 'cantidad' => 101, 'precio_unitario' => '999999.99'];
    $this->actingAs($this->operator)->postJson(route('orden_compra.store'), $payload)->assertUnprocessable();
    expect(OrdenCompra::count())->toBe(0);
});

it('rejects inactive references in new orders', function (string $reference) {
    $this->$reference->update(['estado' => 'ANULADO']);
    $this->actingAs($this->operator)->postJson(route('orden_compra.store'), $this->payload)->assertUnprocessable();
    expect(OrdenCompra::count())->toBe(0);
})->with(['employee', 'supplier', 'product']);

it('preserves existing historical references and prices when editing', function () {
    $order = $this->service->create($this->payload);
    $this->employee->update(['estado' => 'ANULADO']);
    $this->supplier->update(['estado' => 'ANULADO']);
    $this->product->update(['estado' => 'ANULADO', 'costo' => '0.15']);
    $this->actingAs($this->operator)->put(route('orden_compra.update', $order->id), $this->payload)->assertRedirect();
    expect($order->fresh()->subtotal)->toBe('0.30');
    $this->get(route('orden_compra.edit', $order->id))->assertOk()->assertSee('anulado');
});

it('does not allow replacing a reference with a different inactive record', function () {
    $order = $this->service->create($this->payload);
    $other = Producto::create(array_replace($this->productData, ['nombre' => 'Anulado', 'estado' => 'ANULADO']));
    $payload = $this->payload;
    $payload['productos'][0]['producto_id'] = $other->id;
    $this->actingAs($this->operator)->putJson(route('orden_compra.update', $order->id), $payload)
        ->assertUnprocessable()->assertJsonValidationErrors('productos.0.producto_id');
});

it('escapes product names and renders the correct order actions', function () {
    $this->product->update(['nombre' => '<img src=x onerror=alert(1)>']);
    $order = $this->service->create($this->payload);
    $this->actingAs($this->operator)->get(route('orden_compra.edit', $order->id))->assertOk()
        ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)->assertDontSee('<img src=x onerror=alert(1)>', false);
    $this->get(route('orden_compra.index'))->assertOk()->assertDontSee('Aprobar');
    $this->actingAs($this->admin)->get(route('orden_compra.index'))->assertOk()->assertSee('Aprobar');
    $this->service->approve($order->id, $this->admin);
    $this->get(route('orden_compra.index'))->assertOk()->assertDontSee(route('orden_compra.edit', $order->id), false)->assertDontSee('Aprobar');
    $this->get(route('orden_compra.show', $order->id))->assertOk()->assertSee($this->admin->name);
});

it('excludes deactivated people even when their names match', function () {
    $this->employee->update(['estado' => 'ANULADO']);
    Cliente::create([
        'nombre' => 'Ana Cliente Anulado', 'tipo_documento_id' => $this->documentType->id,
        'numero_documento' => '87654321', 'email' => 'cliente@example.test', 'telefono' => '999888777',
        'direccion' => 'Oficina', 'fecha_nacimiento' => '1990-01-01', 'estado' => 'ANULADO',
    ]);
    $this->actingAs($this->operator)->get(route('empleados.buscar', ['buscarpor' => 'Ana']))->assertOk()->assertDontSee('Ana Compras');
    $this->get(route('clientes.buscar', ['buscarpor' => 'Ana']))->assertOk()->assertDontSee('Ana Cliente Anulado');
});

it('filters orders using the field submitted by the search form', function () {
    $this->service->create($this->payload);
    $this->actingAs($this->operator)->get(route('orden_compra.buscar', ['buscarpor' => 'Proveedor Uno']))->assertOk()->assertSee('OC-000001');
    $this->get(route('orden_compra.buscar', ['buscarpor' => 'No coincide']))->assertOk()->assertDontSee('OC-000001');
});

it('keeps filters on pagination links', function () {
    for ($i = 0; $i < 11; $i++) {
        Producto::create(array_replace($this->productData, ['nombre' => 'Filtro '.$i]));
    }
    $this->actingAs($this->operator)->get(route('productos.buscar', ['buscarpor' => 'Filtro']))
        ->assertOk()->assertSee('buscarpor=Filtro', false);
});

it('accepts optional product descriptions and rejects negative or overprecise prices', function () {
    $payload = $this->productData;
    $payload['descripcion'] = null;
    $this->actingAs($this->operator)->post(route('productos.store'), $payload)->assertRedirect();
    expect(Producto::latest('id')->first()->descripcion)->toBeNull();
    foreach (['-1', '0.001', '1000000.00'] as $cost) {
        $payload['costo'] = $cost;
        $this->postJson(route('productos.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('costo');
    }
});

it('validates unique supplier identifiers while allowing unchanged values on update', function () {
    $payload = $this->supplier->only(['razon_social', 'ruc', 'tipo_proveedor_id', 'telefono', 'email', 'direccion']);
    $this->actingAs($this->operator)->postJson(route('proveedores.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors(['ruc', 'email']);
    $this->put(route('proveedores.update', $this->supplier->id), $payload)->assertRedirect();
    $payload['email'] = 'invalid';
    $this->putJson(route('proveedores.update', $this->supplier->id), $payload)->assertUnprocessable()->assertJsonValidationErrors('email');
});

it('validates employee document length uniqueness and salary', function () {
    $payload = $this->employee->only(['nombre', 'tipo_documento_id', 'cargo_id', 'numero_documento', 'telefono', 'direccion', 'fecha_nacimiento', 'salario']);
    $this->actingAs($this->operator)->put(route('empleados.update', $this->employee->id), $payload)->assertRedirect();
    $this->postJson(route('empleados.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('numero_documento');
    $payload['numero_documento'] = str_repeat('1', 31);
    $payload['salario'] = '-1';
    $this->postJson(route('empleados.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors(['numero_documento', 'salario']);
});

it('requires nonempty catalog descriptions and unique job titles', function () {
    $this->actingAs($this->operator);
    foreach (['categorias' => $this->category, 'marcas' => $this->brand, 'unidades' => $this->unit, 'cargos' => $this->cargo] as $prefix => $record) {
        $this->putJson(route($prefix.'.update', $record->id), ['descripcion' => null])->assertUnprocessable()->assertJsonValidationErrors('descripcion');
    }
    $this->postJson(route('cargos.store'), ['descripcion' => $this->cargo->descripcion])->assertUnprocessable()->assertJsonValidationErrors('descripcion');
});

it('uses the correct inverse relationships', function () {
    expect($this->cargo->empleados->modelKeys())->toBe([$this->employee->id]);
    expect($this->supplierType->proveedores->first())->toBeInstanceOf(Proveedor::class);
    expect($this->product->categoria->id)->toBe($this->category->id);
});

it('returns 404 for missing records on edit pages', function () {
    $this->actingAs($this->operator);
    foreach (['productos', 'clientes', 'empleados', 'proveedores', 'orden_compra'] as $prefix) {
        $this->get(route($prefix.'.edit', 99999))->assertNotFound();
    }
});

it('registers only controller actions that exist', function () {
    foreach (Route::getRoutes() as $route) {
        $action = $route->getActionName();
        if (str_starts_with($action, 'App\\Http\\Controllers\\')) {
            [$controller, $method] = explode('@', $action);
            expect(method_exists($controller, $method))->toBeTrue($action);
        }
    }
});

it('creates accounts from the console without a public registration endpoint', function () {
    $this->artisan('procom:user', ['email' => 'admin-created@example.test', '--admin' => true])
        ->expectsQuestion('Nombre', 'Administrador')
        ->expectsQuestion('Contraseña (mínimo 12 caracteres)', 'strong-password-for-tests')
        ->expectsQuestion('Repetir contraseña', 'strong-password-for-tests')
        ->assertSuccessful();
    $user = User::where('email', 'admin-created@example.test')->firstOrFail();
    expect($user->isAdministrator())->toBeTrue()->and(Hash::check('strong-password-for-tests', $user->password))->toBeTrue();
});

it('retains old document numbers when upgrading an existing database', function () {
    $order = $this->service->create($this->payload);
    $order->numero_documento = 'OC-900000';
    $order->save();
    $migration = require database_path('migrations/2026_12_16_000001_add_purchase_order_controls.php');
    $migration->down();
    $migration->up();
    expect($order->fresh()->numero_documento)->toBe('OC-900000');
    expect($this->service->create($this->payload)->numero_documento)->toBe('OC-900001');
    expect($this->operator->fresh()->role)->toBe(User::ROLE_OPERATOR);
});

it('renders catalog modals once and submits their real update endpoints', function () {
    $this->actingAs($this->operator);
    foreach (['categorias' => [$this->category, 'Categoria'], 'marcas' => [$this->brand, 'Marca'], 'unidades' => [$this->unit, 'Unidad'], 'cargos' => [$this->cargo, 'Cargo']] as $prefix => [$record, $name]) {
        $response = $this->get(route($prefix.'.index'))->assertOk();
        expect(substr_count($response->getContent(), 'id="mdlEdit'.$name.'"'))->toBe(1);
        $response->assertSee('data-update-url="'.route($prefix.'.update', $record->id).'"', false);
        $this->put(route($prefix.'.update', $record->id), ['descripcion' => 'Actualizado '.$name])->assertRedirect();
        expect($record->fresh()->descripcion)->toBe('Actualizado '.$name);
    }
});

it('loads product relationships without a query for each row', function () {
    $this->actingAs($this->operator);
    DB::enableQueryLog();
    $this->get(route('productos.index'))->assertOk();
    $singleCount = count(DB::getQueryLog());
    DB::disableQueryLog();
    for ($i = 0; $i < 9; $i++) {
        Producto::create(array_replace($this->productData, ['nombre' => 'Producto '.$i]));
    }
    DB::flushQueryLog();
    DB::enableQueryLog();
    $this->get(route('productos.index'))->assertOk();
    $manyCount = count(DB::getQueryLog());
    DB::disableQueryLog();
    expect($manyCount)->toBeLessThanOrEqual($singleCount);
});

it('handles invalid legacy catalog costs without losing historical prices', function () {
    $order = $this->service->create($this->payload);
    $this->product->update(['costo' => '-1.00']);
    $this->actingAs($this->operator)->postJson(route('orden_compra.store'), $this->payload)
        ->assertUnprocessable()->assertJsonValidationErrors('productos.0.precio_unitario');
    $this->put(route('orden_compra.update', $order->id), $this->payload)->assertRedirect();
    expect($order->fresh()->subtotal)->toBe('0.30');
});

it('renders all redesigned business pages with the shared shell', function () {
    $this->actingAs($this->operator);
    foreach (['dashboard', 'productos.index', 'productos.create', 'clientes.index', 'clientes.create', 'empleados.index', 'empleados.create', 'proveedores.index', 'proveedores.create', 'categorias.index', 'marcas.index', 'unidades.index', 'cargos.index', 'orden_compra.index', 'orden_compra.create'] as $name) {
        $this->get(route($name))->assertOk()->assertSee('Navegación principal')->assertSee('Saltar al contenido')
            ->assertDontSee('/vendor/adminlte/', false)->assertDontSee('cdn.jsdelivr.net', false);
    }
    foreach (['productos' => $this->product, 'empleados' => $this->employee, 'proveedores' => $this->supplier] as $module => $record) {
        $this->get(route($module.'.edit', $record->id))->assertOk()->assertSee('Guardar cambios');
    }
});

it('shows real dashboard metrics and recent order state', function () {
    $payload = $this->payload;
    $payload['fecha_compra'] = now()->toDateString();
    $order = $this->service->create($payload);
    $this->service->approve($order->id, $this->admin);
    $this->service->create($payload);
    $response = $this->actingAs($this->operator)->get(route('dashboard'))->assertOk();
    $response->assertViewHas('stats', fn ($stats) => $stats['pending'] === 1 && $stats['approved'] === 1
        && $stats['products'] === 1 && $stats['suppliers'] === 1 && (float) $stats['monthly_total'] === 0.3);
    $response->assertSee('OC-000001')->assertSee('OC-000002')->assertSee('Aprobado')->assertSee('Pendiente');
});

it('preserves invalid product input and displays field errors', function () {
    $payload = $this->productData;
    $payload['nombre'] = 'Producto a corregir';
    $payload['costo'] = '-1';
    $this->actingAs($this->operator)->from(route('productos.create'))->post(route('productos.store'), $payload)
        ->assertRedirect(route('productos.create'))->assertSessionHasErrors('costo');
    $this->get(route('productos.create'))->assertOk()->assertSee('Producto a corregir')->assertSee('aria-invalid="true"', false);
});

it('preserves catalog editing context after a validation error', function () {
    $payload = ['descripcion' => '', '_catalog_id' => (string) $this->category->id];
    $this->actingAs($this->operator)->from(route('categorias.index'))
        ->put(route('categorias.update', $this->category->id), $payload)->assertRedirect(route('categorias.index'));
    $this->get(route('categorias.index'))->assertOk()->assertSee('data-open-on-error', false)
        ->assertSee('action="'.route('categorias.update', $this->category->id).'"', false);
});
