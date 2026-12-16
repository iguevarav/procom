<x-card title="Información del cliente" description="Datos de identificación y contacto.">
<div class="row">
<x-field class="col-12" name="nombre" label="Nombre completo" :value="$record->nombre ?? ''" required maxlength="255" placeholder="Nombres y apellidos" />
<x-field class="col-md-6" name="tipo_documento_id" label="Tipo de documento" :value="$record->tipo_documento_id ?? ''" :options="$tipos_documento->pluck('descripcion','id')" required />
<x-field class="col-md-6" name="numero_documento" label="Número de documento" :value="$record->numero_documento ?? ''" required maxlength="30" />
<x-field class="col-md-6" name="email" label="Correo electrónico" type="email" :value="$record->email ?? ''" required maxlength="255" placeholder="correo@ejemplo.com" />
<x-field class="col-md-6" name="telefono" label="Teléfono" type="tel" :value="$record->telefono ?? ''" required maxlength="30" />
<x-field class="col-12" name="direccion" label="Dirección" :value="$record->direccion ?? ''" required maxlength="255" />
<x-field class="col-md-6" name="fecha_nacimiento" label="Fecha de nacimiento" type="date" :value="$record->fecha_nacimiento ?? ''" :max="now()->toDateString()" required />
</div></x-card>
