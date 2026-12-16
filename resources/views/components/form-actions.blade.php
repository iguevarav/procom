@props(['cancel', 'form', 'label' => 'Guardar cambios'])
<div class="form-actions"><p class="text-secondary small mb-0"><span class="text-danger">*</span> Campos obligatorios</p><div class="d-flex gap-2"><x-button :href="$cancel" variant="secondary">Cancelar</x-button><x-button type="submit" :form="$form" icon="check">{{ $label }}</x-button></div></div>
