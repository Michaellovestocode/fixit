<section class="hero" aria-labelledby="hero-title">
    <div class="container hero__inner">
        <div class="hero__copy">
            <h1 id="hero-title" class="hero__title rise" style="--i: 1"><span>Make tech</span><span>work for you.</span></h1>
            <p class="hero__lead rise" style="--i: 1">
                From the laptop you rely on to the systems your business runs on, get practical technology help from one team.
            </p>
            <div class="hero__actions rise" style="--i: 3">
                <a href="{{ route('services.index') }}" class="btn btn--primary btn--lg">Explore our services <x-ui.icon name="chevron-right" :size="18" /></a>
                <x-ui.enquiry-button variant="outline-light" size="lg">Talk to our team</x-ui.enquiry-button>
            </div>
            <p class="hero__aside">What can we help you move forward?<br><span class="hero__keyword" data-home-keyword>Repair</span></p>
        </div>

        <x-sections.hero-visual />
    </div>
</section>
