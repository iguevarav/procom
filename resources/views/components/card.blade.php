@props(['title' => null, 'description' => null, 'body' => true])
<section {{ $attributes->class(['card']) }}>
    @if($title)<div class="card-header"><div><h2 class="card-title">{{ $title }}</h2>@if($description)<div class="text-secondary small mt-1">{{ $description }}</div>@endif</div>@isset($actions)<div class="ms-auto">{{ $actions }}</div>@endisset</div>@endif
    <div class="{{ $body ? 'card-body' : '' }}">{{ $slot }}</div>
    @isset($footer)<div class="card-footer">{{ $footer }}</div>@endisset
</section>
