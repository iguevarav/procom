@php
    $editId = 'mdlEdit'.$suffix;
    $createForm = 'formRegistrar'.$suffix;
    $editForm = 'formActualizar'.$suffix;
    $oldId = old('_catalog_id');
    $editingId = is_scalar($oldId) && ctype_digit((string)$oldId) ? (int)$oldId : null;
@endphp
<x-layout :title="$title" section="Catálogos">
<x-page-header :title="$title" eyebrow="CATÁLOGOS" :description="$description"><x-button icon="plus" data-bs-toggle="modal" :data-bs-target="'#'.$createId">Registrar {{ mb_strtolower($singular) }}</x-button></x-page-header>
<x-card :body="false">
<div class="list-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3"><div><h2 class="card-title mb-1">{{ $title }} del sistema</h2><span class="text-secondary small">{{ $records->total() }} registros encontrados</span></div><x-search :action="route($module.'.buscar')" placeholder="Buscar por descripción…" /></div>
<x-table :headers="[$singular,'Estado','Acciones']" :empty="$records->isEmpty()" :id="'table_'.$module" :icon="$icon" :empty-title="'Todavía no hay '.mb_strtolower($title)" empty-description="Registra un elemento o ajusta tu búsqueda.">
@foreach($records as $record)<tr>
<td><div class="record-cell"><span class="record-avatar"><x-icon :name="$icon" /></span><div><div class="record-name">{{ $record->descripcion }}</div><div class="record-id">#{{ str_pad($record->id,4,'0',STR_PAD_LEFT) }}</div></div></div></td>
<td><x-status :value="$record->estado" /></td><td><div class="row-actions"><x-button variant="secondary" size="sm" icon="edit" data-catalog-edit data-bs-toggle="modal" :data-bs-target="'#'.$editId" :data-update-url="route($module.'.update',$record->id)" :data-description="$record->descripcion" :data-record-id="$record->id">Editar</x-button><x-delete-button :action="route($module.'.destroy',$record->id)" /></div></td>
</tr>@endforeach
</x-table>
<x-pagination :records="$records" />
</x-card>
<x-modal :id="$createId" :title="'Registrar '.mb_strtolower($singular)" :form="$createForm" submit="Registrar" :open="$errors->any() && !$editingId">
<form id="{{ $createForm }}" method="POST" action="{{ route($module.'.store') }}">@csrf<x-field name="descripcion" :id="'create-'.$module.'-descripcion'" label="Descripción" required maxlength="255" placeholder="Escribe una descripción" help="Usa un nombre breve y fácil de reconocer." /></form>
</x-modal>
<x-modal :id="$editId" :title="'Actualizar '.mb_strtolower($singular)" :form="$editForm" submit="Guardar cambios" :open="$errors->any() && (bool)$editingId">
<form id="{{ $editForm }}" method="POST" action="{{ route($module.'.update',$editingId ?? 0) }}">@csrf @method('PUT')<input type="hidden" name="_catalog_id" value="{{ $editingId }}"><x-field name="descripcion" :id="'edit-'.$module.'-descripcion'" label="Descripción" required maxlength="255" /></form>
</x-modal>
</x-layout>
