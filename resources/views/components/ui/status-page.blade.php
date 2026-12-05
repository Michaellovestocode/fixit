@props(['title', 'text'])
<section class="status-page">
    <div class="container status-page__inner">
        <h1 class="status-page__title">{{ $title }}</h1>
        <p class="status-page__text">{{ $text }}</p>
        <div class="status-page__actions">{{ $slot }}</div>
    </div>
</section>
