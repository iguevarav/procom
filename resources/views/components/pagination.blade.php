@props(['records'])
<div class="card-footer d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
    <p class="m-0 text-secondary small">@if($records->total()) Mostrando <strong>{{ $records->firstItem() }}–{{ $records->lastItem() }}</strong> de {{ $records->total() }} registros @else 0 registros @endif</p>
    {{ $records->onEachSide(1)->links('components.pagination-links') }}
</div>
