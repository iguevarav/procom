@props(['headers', 'empty' => false, 'emptyTitle' => 'No hay registros para mostrar', 'emptyDescription' => 'Agrega un registro o prueba con otro término de búsqueda.', 'icon' => 'box', 'numeric' => []])
@if($empty)
<x-empty-state :title="$emptyTitle" :description="$emptyDescription" :icon="$icon" />
@else
<div class="table-responsive">
<table data-columns="{{ count($headers) }}" {{ $attributes->class(['table', 'table-vcenter', 'table-hover', 'card-table', 'procom-table']) }}>
    <thead><tr>@foreach($headers as $index => $header)<th scope="col" @class(['text-end' => in_array($index, $numeric)])>{{ $header }}</th>@endforeach</tr></thead>
    <tbody>{{ $slot }}</tbody>
</table>
</div>
@endif
