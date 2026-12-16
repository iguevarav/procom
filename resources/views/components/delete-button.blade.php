@props(['action', 'label' => 'Anular', 'message' => '¿Deseas anular este registro?'])
<form action="{{ $action }}" method="POST" class="d-inline" data-confirm="{{ $message }}">
    @csrf @method('DELETE')
    <x-button type="submit" variant="danger" size="sm" icon="trash">{{ $label }}</x-button>
</form>
