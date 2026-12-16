@if($paginator->hasPages())
<nav aria-label="Paginación de registros"><ul class="pagination gap-1">
<li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">@if($paginator->onFirstPage())<span class="page-link" aria-disabled="true">Anterior</span>@else<a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>@endif</li>
@foreach($elements as $element)
@if(is_string($element))<li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>@endif
@if(is_array($element))@foreach($element as $page => $url)<li class="page-item {{ $page === $paginator->currentPage() ? 'active' : '' }}">@if($page === $paginator->currentPage())<span class="page-link" aria-current="page">{{ $page }}</span>@else<a class="page-link" href="{{ $url }}" aria-label="Ir a página {{ $page }}">{{ $page }}</a>@endif</li>@endforeach
@endif
@endforeach
<li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">@if($paginator->hasMorePages())<a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>@else<span class="page-link" aria-disabled="true">Siguiente</span>@endif</li>
</ul></nav>
@endif
