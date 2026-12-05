@php
    $projects = $catalog->projects();
@endphp
<section id="projects" class="home-projects section" aria-labelledby="projects-title">
    <div class="container">
        <div class="home-projects__heading">
            <div>
                <p class="home-showcase__eyebrow">Selected concepts</p>
                <h2 id="projects-title">Ideas shaped around real work.</h2>
            </div>
            <div class="home-projects__controls" aria-label="Project carousel controls">
                <button type="button" data-project-prev aria-label="Scroll to previous projects"><x-ui.icon name="chevron-right" :size="18" /></button>
                <button type="button" data-project-next aria-label="Scroll to next projects"><x-ui.icon name="chevron-right" :size="18" /></button>
            </div>
        </div>

        <p class="home-projects__intro">A few directions we can take across web, mobile and automation. These are sample concepts, not client case studies.</p>

        <div class="home-projects__track" data-project-carousel tabindex="0" aria-label="Sample project concepts">
            @foreach ($projects as $project)
                <article class="home-project-card">
                    <div class="home-project-card__visual">
                        <x-cards.project-visual :variant="$project['visual']" :image="$project['image'] ?? null" :alt="$project['image_alt'] ?? ''" :width="$project['image_width'] ?? 900" :height="$project['image_height'] ?? 1200" loading="lazy" />
                        <span>{{ ! empty($project['sample']) ? 'Sample concept' : $project['category'] }}</span>
                    </div>
                    <div class="home-project-card__body">
                        <p class="home-project-card__category">{{ $project['category'] }}</p>
                        <h3>{{ $project['title'] }}</h3>
                        <p>{{ $project['description'] }}</p>
                        <x-ui.enquiry-button variant="link" mode="quote" :service="$project['service']" class="home-project-card__arrow" aria-label="Discuss a project like {{ $project['title'] }}"><x-ui.icon name="chevron-right" :size="17" /></x-ui.enquiry-button>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="home-projects__cta">Have a project in mind? <x-ui.enquiry-button variant="link">Talk to us <x-ui.icon name="chevron-right" :size="14" /></x-ui.enquiry-button> <span aria-hidden="true">·</span> <a href="{{ route('projects.index') }}" class="btn btn--link">View all projects <x-ui.icon name="chevron-right" :size="14" /></a></p>
    </div>
</section>