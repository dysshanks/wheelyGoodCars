@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false, 'placeholder' => '', 'error' => null])

<div class="field-wrapper mb-xl">
    <label class="input-label" for="{{ $name }}">{{ $label }} @if(!$required)<span class="input-label--optional">(optioneel)</span>@endif</label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}"
           @if($required) required @endif placeholder="{{ $placeholder }}"
           class="input-field @error($name) is-invalid @enderror" data-validate>
    @error($name)
        <p class="field-error">⚠ {{ $message }}</p>
    @enderror
</div>
