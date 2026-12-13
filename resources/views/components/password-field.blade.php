@props(['id', 'label', 'toggleLabel' => 'mật khẩu'])

<div>
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <div class="password-field">
        <input id="{{ $id }}" type="password" {{ $attributes->class('form-control') }}>
        <button class="password-toggle" type="button" aria-controls="{{ $id }}" aria-label="Hiện {{ $toggleLabel }}" data-password-toggle hidden>
            <span data-password-show><x-icon name="eye" /></span>
            <span data-password-hide hidden><x-icon name="eye-off" /></span>
        </button>
    </div>
</div>
