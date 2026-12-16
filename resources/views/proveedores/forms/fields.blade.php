<x-card title="Información del proveedor" description="Identificación comercial y datos de contacto."><div class="row">
<x-field class="col-12" name="razon_social" label="Razón social" :value="$record->razon_social ?? ''" required maxlength="255" />
<x-field class="col-md-6" name="ruc" label="RUC" :value="$record->ruc ?? ''" required minlength="11" maxlength="11" inputmode="numeric" />
<x-field class="col-md-6" name="tipo_proveedor_id" label="Tipo de proveedor" :value="$record->tipo_proveedor_id ?? ''" :options="$tipos_proveedor->pluck('descripcion','id')" required />
<x-field class="col-md-6" name="telefono" label="Teléfono" type="tel" :value="$record->telefono ?? ''" required minlength="9" maxlength="9" inputmode="numeric" />
<x-field class="col-md-6" name="email" label="Correo electrónico" type="email" :value="$record->email ?? ''" required maxlength="255" placeholder="contacto@empresa.com" />
<x-field class="col-12" name="direccion" label="Dirección" :value="$record->direccion ?? ''" required maxlength="255" />
</div></x-card>
