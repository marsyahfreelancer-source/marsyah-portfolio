@props(['name', 'label', 'type' => 'text', 'value' => null, 'autocomplete' => null])
<div class="adm-field">
    <label for="{{ $name }}" class="adm-label">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
           @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
           @error($name) aria-invalid="true" @enderror required class="adm-input">
    @error($name) <p class="adm-error">{{ $message }}</p> @enderror
</div>
