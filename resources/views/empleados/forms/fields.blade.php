<x-card title="Información personal" description="Identificación y datos de contacto del empleado." class="mb-4"><div class="row">
<x-field class="col-12" name="nombre" label="Nombre completo" :value="$record->nombre ?? ''" required maxlength="255" />
<x-field class="col-md-6" name="tipo_documento_id" label="Tipo de documento" :value="$record->tipo_documento_id ?? ''" :options="$tipos_documento->pluck('descripcion','id')" required />
<x-field class="col-md-6" name="numero_documento" label="Número de documento" :value="$record->numero_documento ?? ''" required maxlength="30" />
<x-field class="col-md-6" name="telefono" label="Teléfono" type="tel" :value="$record->telefono ?? ''" required minlength="9" maxlength="9" inputmode="numeric" />
<x-field class="col-md-6" name="fecha_nacimiento" label="Fecha de nacimiento" type="date" :value="$record->fecha_nacimiento ?? ''" :max="now()->toDateString()" required />
<x-field class="col-12" name="direccion" label="Dirección" :value="$record->direccion ?? ''" required maxlength="255" />
</div></x-card>
<x-card title="Información laboral" description="Cargo y remuneración del empleado."><div class="row">
<x-field class="col-md-6" name="cargo_id" label="Cargo" :value="$record->cargo_id ?? ''" :options="$cargos->pluck('descripcion','id')" required />
<x-field class="col-md-6" name="salario" label="Salario (S/)" type="number" :value="$record->salario ?? ''" min="0" max="99999999.99" step="0.01" required placeholder="0.00" />
</div></x-card>
