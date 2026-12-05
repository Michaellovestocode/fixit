@props(['mode' => 'enquiry', 'service' => null, 'variant' => 'primary', 'size' => 'md'])
@php
    // The link works without JavaScript (it opens the homepage form). With JavaScript, app.js
    // intercepts the click, scrolls to the form on this page and preselects the mode and service.
    $query = array_filter([
        'mode' => $mode === 'quote' ? 'quote' : null,
        'service' => $service,
    ]);
    $href = route('home', $query).'#contact';
@endphp
<a href="{{ $href }}"
   {{ $attributes->class(['btn', 'btn--'.$variant, 'btn--'.$size => $size !== 'md']) }}
   data-enquiry
   data-mode="{{ $mode }}"
   @if ($service) data-service="{{ $service }}" @endif>{{ $slot }}</a>
