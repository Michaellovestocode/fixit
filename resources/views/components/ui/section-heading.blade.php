@props(['id' => null, 'title', 'tone' => 'light'])
<div {{ $attributes->class(['section-heading', 'section-heading--dark' => $tone === 'dark']) }}>
    <h2 @if ($id) id="{{ $id }}" @endif class="section-heading__title">{{ $title }}</h2>
    @if (trim((string) $slot) !== '')
        <p class="section-heading__lead">{{ $slot }}</p>
    @endif
</div>
