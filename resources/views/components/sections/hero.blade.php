<section class="hero" aria-labelledby="hero-title">
    <div class="container hero__inner">
        <div class="hero__copy">
            <p class="hero__eyebrow rise" style="--i: 1">Computer repair, IT support &amp; digital solutions</p>
            <h1 id="hero-title" class="hero__title rise" style="--i: 1"><span>Make tech</span><span class="hero__title-accent">work for you.</span></h1>
            <p class="hero__lead rise" style="--i: 1">
                From the laptop you rely on to the systems your business runs on, get practical technology help from one team that explains every step in plain English.
            </p>
            <div class="hero__actions rise" style="--i: 3">
                <a href="{{ route('services.index') }}" class="btn btn--primary btn--lg">Explore our services <x-ui.icon name="chevron-right" :size="18" /></a>
                <x-ui.enquiry-button variant="outline-light" size="lg">Talk to our team</x-ui.enquiry-button>
            </div>
            <ul class="hero__chips" aria-label="Services">
                <li><x-ui.icon name="wrench" :size="14" />Computer repair</li>
                <li><x-ui.icon name="globe" :size="14" />Web &amp; app development</li>
                <li><x-ui.icon name="workflow" :size="14" />Automation</li>
                <li><x-ui.icon name="headset" :size="14" />IT support</li>
            </ul>
        </div>
        <x-sections.hero-ecosystem />
    </div>
</section>
