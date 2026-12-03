@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'autocomplete' => null,
])

<div class="fg">
    <label class="l" for="{{ $name }}">{{ $label }}</label>
    <div @class(['password-input' => $type === 'password'])>
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @class(['bad' => $errors->has($name)])
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        >
        @if($type === 'password')
            <button
                type="button"
                class="password-toggle"
                data-toggle-password
                aria-label="Tampilkan password"
                aria-pressed="false"
                aria-controls="{{ $name }}"
            >
                <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.9M6.2 6.2C3.5 8.1 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4-.8"/>
                </svg>
            </button>
        @endif
    </div>
    @error($name)<div class="err" id="{{ $name }}-error">{{ $message }}</div>@enderror
</div>
