@props(['name', 'label', 'autocomplete' => 'current-password'])
<div class="adm-field">
    <label for="{{ $name }}" class="adm-label">{{ $label }}</label>
    <div style="position:relative">
        <input id="{{ $name }}" name="{{ $name }}" type="password" autocomplete="{{ $autocomplete }}"
               @error($name) aria-invalid="true" @enderror required class="adm-input" style="padding-right:40px">
        <button type="button" class="adm-eye" aria-label="Tampilkan atau sembunyikan password"
                onclick="const i=this.previousElementSibling;i.type=i.type==='password'?'text':'password'">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
    </div>
    @error($name) <p class="adm-error">{{ $message }}</p> @enderror
</div>
