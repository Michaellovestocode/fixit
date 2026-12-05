@php
    $featuredProject = $catalog->projects()[0] ?? null;
    $serviceHighlights = array_slice($catalog->services(), 0, 4);
@endphp
@if ($featuredProject)
    <section id="about" class="home-showcase section" aria-labelledby="showcase-title">
        <div class="container">
            <header class="home-showcase__heading">
                <p class="home-showcase__eyebrow">Featured project concept</p>
                <h2 id="showcase-title">{{ $featuredProject['title'] }}</h2>
                <p>Concept by {{ $site->name() }}</p>
            </header>

            <figure class="home-showcase__frame">
                <div class="home-showcase__canvas">
                    <x-cards.project-visual :variant="$featuredProject['visual']" image="images/home/computer-repair.webp" alt="A technician repairing the internal components of a desktop computer" :width="900" :height="675" loading="lazy" />
                </div>
                <figcaption>Computer repair technician at work</figcaption>
            </figure>

            <a class="home-showcase__video-link" href="{{ route('projects.index') }}">
                Explore all project concepts <x-ui.icon name="chevron-right" :size="15" />
            </a>

            <div class="home-showcase__details">
                <div class="home-showcase__intro">
                    <span class="home-showcase__app-icon"><x-ui.icon name="layers" :size="24" /></span>
                    <h3>One team for every layer of your technology.</h3>
                    <p>From dependable computer support to websites, apps and connected workflows, we help make technology useful in the real world.</p>
                    <a href="{{ route('services.index') }}" class="btn btn--primary">Explore our services</a>
                </div>
                <ul class="home-showcase__services" aria-label="Our service areas">
                    @foreach ($serviceHighlights as $service)
                        <li>
                            <x-ui.icon :name="$service['icon']" :size="17" />
                            <div><strong>{{ $service['title'] }}</strong><span>{{ $service['summary'] }}</span></div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endif
