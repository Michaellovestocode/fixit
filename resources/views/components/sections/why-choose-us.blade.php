<section id="why-us" class="section section--navy" aria-labelledby="why-title">
    <div class="container why">
        <div class="why__intro">
            <x-ui.section-heading id="why-title" title="Why clients choose us" tone="dark">
                Technology works best when the people behind it are dependable. Here is what you can expect
                when you work with us.
            </x-ui.section-heading>
            <x-ui.enquiry-button size="lg" class="why__cta">Talk to us about your project</x-ui.enquiry-button>
        </div>

        <ul class="why__list">
            @foreach ($catalog->whyChooseUs() as $item)
                <li class="why__item">
                    <span class="why__tile"><x-ui.icon :name="$item['icon']" :size="22" /></span>
                    <div>
                        <h3 class="why__title">{{ $item['title'] }}</h3>
                        <p class="why__text">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
