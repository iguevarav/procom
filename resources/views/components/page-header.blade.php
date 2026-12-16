@props(['title', 'description' => null, 'eyebrow' => null])
<div class="page-header d-print-none mb-4">
    <div class="row g-3 align-items-center">
        <div class="col">
            @if($eyebrow)<div class="page-pretitle mb-2">{{ $eyebrow }}</div>@endif
            <h1 class="page-title">{{ $title }}</h1>
            @if($description)<p class="text-secondary mt-2 mb-0 page-description">{{ $description }}</p>@endif
        </div>
        @if(!$slot->isEmpty())<div class="col-12 col-md-auto d-flex flex-wrap gap-2">{{ $slot }}</div>@endif
    </div>
</div>
