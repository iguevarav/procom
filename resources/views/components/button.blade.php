@props(['href' => null, 'variant' => 'primary', 'icon' => null, 'type' => 'button', 'size' => null])
@php($classes = 'btn '.(['primary'=>'btn-primary','secondary'=>'btn-outline-secondary','danger'=>'btn-outline-danger','success'=>'btn-success','quiet'=>'btn-ghost-secondary'][$variant] ?? 'btn-primary').($size ? ' btn-'.$size : ''))
@if ($href)
<a href="{{ $href }}" {{ $attributes->class([$classes]) }}>@if($icon)<x-icon :name="$icon" />@endif{{ $slot }}</a>
@else
<button type="{{ $type }}" {{ $attributes->class([$classes]) }}>@if($icon)<x-icon :name="$icon" />@endif{{ $slot }}</button>
@endif
