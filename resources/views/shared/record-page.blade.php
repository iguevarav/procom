@php
    $isEdit = isset($record);
    $formId = $isEdit ? 'formActualizar'.$suffix : 'formRegistrar'.$suffix;
@endphp
<x-layout :title="$isEdit ? 'Editar '.mb_strtolower($singular) : 'Nuevo '.mb_strtolower($singular)" :section="$title">
<x-page-header :title="$isEdit ? 'Editar '.mb_strtolower($singular) : 'Nuevo '.mb_strtolower($singular)" :eyebrow="mb_strtoupper($title)" :description="$description"><x-button :href="route($module.'.index')" variant="secondary" icon="arrow-left">Volver al listado</x-button></x-page-header>
<div class="row g-4"><div class="col-lg-8">
<form id="{{ $formId }}" action="{{ $isEdit ? route($module.'.update',$record->id) : route($module.'.store') }}" method="POST">@csrf @if($isEdit) @method('PUT') @endif @include($fields)</form>
<x-form-actions :cancel="route($module.'.index')" :form="$formId" :label="$isEdit ? 'Guardar cambios' : 'Registrar '.mb_strtolower($singular)" />
</div><div class="col-lg-4"><x-card :title="$helperTitle"><span class="stat-icon stat-blue mb-3"><x-icon :name="$icon" /></span><p class="order-notes mb-0">{{ $helper }}</p></x-card></div></div>
</x-layout>
