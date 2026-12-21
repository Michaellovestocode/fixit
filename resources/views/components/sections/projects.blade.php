@php
    $projects = array_values(array_filter(
        $catalog->projects(),
        static fn (array $project): bool => ! empty($project['home_showcase']) || (! empty($project['url']) && empty($project['sample'])),
    ));
@endphp
<section id="projects" class="home-projects section" aria-labelledby="projects-title">
    <div class="container">
        <div class="home-projects__heading">
            <div>
                <p class="home-showcase__eyebrow">Selected work</p>
                <h2 id="projects-title" class="sr-only">Real projects and fresh website concepts.</h2>
            </div>
            <a class="home-projects__view-all" href="{{ route('projects.index') }}">View all <x-ui.icon name="chevron-right" :size="15" /></a>
        </div>

        <div class="home-projects__viewport" role="region" aria-roledescription="carousel" aria-label="Selected website projects">
            <div class="home-projects__track" data-project-carousel>
                @foreach ([false, true, true] as $isDuplicate)
                    <div class="home-projects__group" @if ($isDuplicate) aria-hidden="true" inert @endif>
                        @foreach ($projects as $project)
                            <article class="home-project-card">
                                @if (! empty($project['url']))
                                    <a class="home-project-card__preview" href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" tabindex="{{ $isDuplicate ? '-1' : '0' }}" aria-label="Visit {{ $project['title'] }} website (opens in a new tab)">
                                        @if (! empty($project['image']))
                                            <div class="home-project-card__visual">
                                                <x-cards.project-visual :variant="$project['visual']" :image="$project['image'] ?? null" :alt="$project['image_alt'] ?? ''" :width="$project['image_width'] ?? 900" :height="$project['image_height'] ?? 1200" :position="$project['image_position'] ?? 'center'" loading="eager" />
                                            </div>
                                        @elseif (! empty($project['preview_theme']))
                                            <x-cards.concept-preview :project="$project" />
                                        @else
                                            <div class="home-project-card__visual">
                                                <x-cards.project-visual :variant="$project['visual']" :alt="$project['image_alt'] ?? ''" />
                                            </div>
                                        @endif
                                        <span class="home-project-card__open" aria-hidden="true"><x-ui.icon name="chevron-right" :size="17" /></span>
                                    </a>
                                @else
                                    <div class="home-project-card__preview" role="img" aria-label="Fictional website concept preview for {{ $project['title'] }}">
                                        @if (! empty($project['image']))
                                            <div class="home-project-card__visual">
                                                <x-cards.project-visual :variant="$project['visual']" :image="$project['image']" :alt="$project['image_alt'] ?? ''" :width="$project['image_width'] ?? 900" :height="$project['image_height'] ?? 1200" :position="$project['image_position'] ?? 'center'" loading="eager" />
                                            </div>
                                        @else
                                            <x-cards.concept-preview :project="$project" />
                                        @endif
                                    </div>
                                @endif
                                <div class="home-project-card__body">
                                    <p class="home-project-card__category">{{ $project['category'] }}</p>
                                    <h3>{{ $project['title'] }}</h3>
                                    <p class="home-project-card__tags">{{ implode(' / ', $project['tags'] ?? []) }}</p>
                                    <p>{{ $project['description'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        <p class="home-projects__cta">Have a project in mind? <x-ui.enquiry-button variant="link">Talk to us <x-ui.icon name="chevron-right" :size="14" /></x-ui.enquiry-button></p>
    </div>
</section>
