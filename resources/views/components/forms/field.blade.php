@props(['name', 'label', 'hint' => null, 'wide' => false, 'quoteOnly' => false])
<div {{ $attributes->class(['field', 'field--wide' => $wide]) }} data-field="{{ $name }}" @if ($quoteOnly) data-quote-only hidden @endif>
    <label for="field-{{ $name }}" class="field__label">
        <span>{{ $label }}</span>
        @if ($hint)
            <span class="field__hint">{{ $hint }}</span>
        @endif
    </label>
    {{ $slot }}
    <p class="field__error" id="error-{{ $name }}" data-error hidden>
        <x-ui.icon name="circle-alert" :size="15" />
        <span data-error-text></span>
    </p>
</div>
