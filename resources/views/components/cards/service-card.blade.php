@props(['service'])
<article class="service-card">
    <div class="service-card__icon"><x-ui.icon :name="$service['icon']" :size="26" /></div>
    <h3 class="service-card__title">{{ $service['title'] }}</h3>
    <p class="service-card__summary">{{ $service['summary'] }}</p>

    <ul class="service-card__list">
        @foreach (array_slice($service['items'], 0, 4) as $item)
            <li>
                <x-ui.icon name="check" :size="16" :stroke-width="2.5" />
                {{ $item }}
            </li>
        @endforeach
    </ul>

    <div class="service-card__actions">
        <a href="{{ route('services.show', $service['slug']) }}" class="service-card__more" aria-label="Learn more about {{ $service['title'] }}">
            Learn more
            <x-ui.icon name="chevron-right" :size="18" />
        </a>
        <x-ui.enquiry-button variant="outline" size="sm" :service="$service['slug']">Enquire now</x-ui.enquiry-button>
    </div>
</article>
