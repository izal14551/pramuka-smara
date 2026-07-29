@props([
    'label' => null,
    'name' => '',
    'id' => null,
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'required' => false,
    'autofocus' => false,
    'togglePassword' => false,
    'helpText' => null
])

@php
    $inputId = $id ?? $name;
    $isPassword = ($type === 'password' || $togglePassword);
    $hasError = $errors->has($name);
@endphp

<div {{ $attributes->merge(['class' => 'mb-3']) }}>
    @if($label)
        <label for="{{ $inputId }}" class="form-label">
            {{ $label }}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <div class="{{ $isPassword ? 'password-wrapper' : '' }}">
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            class="form-control @error($name) is-invalid @enderror"
            {{ $required ? 'required' : '' }}
            {{ $autofocus ? 'autofocus' : '' }}
        >

        @if($isPassword)
            <button type="button" class="toggle-password" onclick="togglePasswordVisibility('{{ $inputId }}', this)" tabindex="-1" aria-label="Toggle Password Visibility">
                <i class="bi bi-eye"></i>
            </button>
        @endif
    </div>

    @if($helpText)
        <div class="form-text text-muted">{{ $helpText }}</div>
    @endif

    @error($name)
        <div class="invalid-feedback d-block mt-1">
            {{ $message }}
        </div>
    @enderror
</div>
