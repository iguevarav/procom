@props(['action', 'placeholder' => 'Buscar registros…'])
<form action="{{ $action }}" method="GET" role="search" class="search-form">
    <label class="visually-hidden" for="list-search">Buscar registros</label>
    <div class="input-icon"><span class="input-icon-addon"><x-icon name="search" /></span><input id="list-search" type="search" name="buscarpor" value="{{ request('buscarpor') }}" maxlength="255" placeholder="{{ $placeholder }}" class="form-control"></div>
    <x-button type="submit" variant="secondary">Buscar</x-button>
    @if(request()->filled('buscarpor'))<x-button :href="$action" variant="quiet">Limpiar</x-button>@endif
</form>
