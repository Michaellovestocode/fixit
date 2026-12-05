@props(['name', 'size' => 24, 'strokeWidth' => 1.75])
<svg {{ $attributes->merge([
    'xmlns' => 'http://www.w3.org/2000/svg',
    'width' => $size,
    'height' => $size,
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => $strokeWidth,
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
    'focusable' => 'false',
]) }}>{!! \App\Support\Icons::markup($name) !!}</svg>
