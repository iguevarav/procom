@props(['title', 'description', 'module', 'records', 'createLabel', 'placeholder' => 'Buscar por nombre…'])
<x-layout :title="$title" section="Directorio">
<x-page-header :title="$title" eyebrow="DIRECTORIO" :description="$description"><x-button :href="route($module.'.create')" icon="plus">{{ $createLabel }}</x-button></x-page-header>
<x-card :body="false"><div class="list-toolbar d-flex flex-wrap align-items-center justify-content-between gap-3"><div><h2 class="card-title mb-1">{{ $title }} del sistema</h2><span class="text-secondary small">{{ $records->total() }} registros encontrados</span></div><x-search :action="route($module.'.buscar')" :placeholder="$placeholder" /></div>{{ $slot }}<x-pagination :records="$records" /></x-card>
</x-layout>
