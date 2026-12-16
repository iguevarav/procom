@props(['name', 'label', 'type' => 'text', 'value' => '', 'options' => null, 'required' => false, 'help' => null, 'id' => null])
@php
    $id = $id ?? str_replace(['[',']','.'], ['-','','-'], $name);
    $current = old($name, $value);
    $current = is_scalar($current) ? (string) $current : '';
    $invalid = $errors->has($name);
@endphp
<div {{ $attributes->only('class')->class(['mb-3']) }}>
    <label for="{{ $id }}" class="form-label">{{ $label }}@if($required)<span class="text-danger ms-1" aria-hidden="true">*</span>@endif</label>
    @if($options !== null)
    <select name="{{ $name }}" id="{{ $id }}" class="form-select {{ $invalid ? 'is-invalid' : '' }}" @required($required) @if($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif($help) aria-describedby="{{ $id }}-help" @endif {{ $attributes->except(['class', 'value']) }}>
        <option value="">Seleccionar</option>
        @foreach($options as $key => $text)<option value="{{ $key }}" @selected($current === (string)$key)>{{ $text }}</option>@endforeach
    </select>
    @elseif($type === 'textarea')
    <textarea name="{{ $name }}" id="{{ $id }}" class="form-control {{ $invalid ? 'is-invalid' : '' }}" rows="3" @required($required) @if($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif($help) aria-describedby="{{ $id }}-help" @endif {{ $attributes->except(['class','value']) }}>{{ $current }}</textarea>
    @else
    <input name="{{ $name }}" id="{{ $id }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : $current }}" class="form-control {{ $invalid ? 'is-invalid' : '' }}" @required($required) @if($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif($help) aria-describedby="{{ $id }}-help" @endif {{ $attributes->except(['class','value']) }}>
    @endif
    @error($name)<div class="invalid-feedback" id="{{ $id }}-error">{{ $message }}</div>@enderror
    @if($help)<div class="form-hint" id="{{ $id }}-help">{{ $help }}</div>@endif
</div>
