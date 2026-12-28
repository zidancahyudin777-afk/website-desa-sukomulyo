@props([
    'code',
    'label' => 'Salin',
    'ariaLabel' => 'Salin kode',
])

<button
    type="button"
    {{ $attributes->merge(['class' => 'btn btn-gov-outline btn-sm js-copy-code']) }}
    data-copy-text="{{ $code }}"
    data-copy-default="{{ $label }}"
    aria-label="{{ $ariaLabel }}"
    aria-live="polite"
>
    {{ $label }}
</button>
