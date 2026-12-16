@props(['id', 'title', 'form', 'submit' => 'Guardar', 'open' => false])
<div class="modal modal-blur fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Title" aria-hidden="true" @if($open) data-open-on-error @endif>
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title" id="{{ $id }}Title">{{ $title }}</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
        <div class="modal-body">{{ $slot }}</div>
        <div class="modal-footer"><x-button variant="secondary" data-bs-dismiss="modal">Cancelar</x-button><x-button type="submit" :form="$form" icon="check">{{ $submit }}</x-button></div>
    </div></div>
</div>
