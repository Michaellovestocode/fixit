@props(['project'])
<article class="project-card">
    <div class="project-card__visual">
        <x-cards.project-visual :variant="$project['visual']" :image="$project['image'] ?? null" :alt="$project['image_alt'] ?? ''" :width="$project['image_width'] ?? 900" :height="$project['image_height'] ?? 1200" :position="$project['image_position'] ?? 'center'" />
        @if (! empty($project['sample']))
            <span class="project-card__badge">Sample project</span>
        @endif
    </div>
    <div class="project-card__body">
        <p class="project-card__category">{{ $project['category'] }}</p>
        <h3 class="project-card__title">{{ $project['title'] }}</h3>
        <p class="project-card__description">{{ $project['description'] }}</p>
        <ul class="project-card__tags" aria-label="Project details">
            @foreach ($project['tags'] as $tag)
                <li class="project-card__tag">{{ $tag }}</li>
            @endforeach
        </ul>
        <div class="project-card__footer">
            <x-ui.enquiry-button variant="link" mode="quote" :service="$project['service']">Start a similar project</x-ui.enquiry-button>
        </div>
    </div>
</article>
