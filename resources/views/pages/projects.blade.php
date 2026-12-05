@extends('layouts.app')

@section('title', 'Projects')
@section('description', 'Explore Decipher Mo Joint computer repair services and project concepts across web development, mobile applications, and business automation.')
@section('page', 'projects')

@php
    $categoryLabels = [
        'Web' => 'Web development',
        'Mobile' => 'Mobile apps',
        'Automation' => 'Automation',
        'Hardware' => 'Computer repair',
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Projects',
        'description' => 'Computer repair services and project concepts from Decipher Mo Joint across web, mobile, and automation.',
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => array_map(fn ($project) => [
                '@type' => 'ListItem',
                'name' => $project['title'],
            ], $projects),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
    <section class="projects-page-hero" aria-labelledby="projects-page-title">
        <div class="container">
            <p class="projects-page__eyebrow">SELECTED WORK & CONCEPTS</p>
            <h1 id="projects-page-title">Projects</h1>
            <p>Ideas shaped around real work. Explore our computer repair specialty alongside concepts across web, mobile, and automation.</p>
        </div>
    </section>

    <section class="projects-page" aria-label="Project portfolio">
        <div class="container" data-projects>
            <div class="projects-page__filters" role="group" aria-label="Filter projects by category">
                <button type="button" data-filter="All" aria-pressed="true">Featured</button>
                @foreach ($categories as $category)
                    <button type="button" data-filter="{{ $category }}" aria-pressed="false">{{ $categoryLabels[$category] ?? $category }}</button>
                @endforeach
            </div>

            <p class="projects-page__status" data-filter-status role="status" aria-live="polite">Showing {{ count($projects) }} projects</p>

            <div class="projects-page__grid">
                @foreach ($projects as $project)
                    <article class="projects-page__card" data-category="{{ $project['category'] }}">
                        <div class="projects-page__visual">
                            <x-cards.project-visual :variant="$project['visual']" :image="$project['image'] ?? null" :alt="$project['image_alt'] ?? ''" :width="$project['image_width'] ?? 900" :height="$project['image_height'] ?? 1200" loading="lazy" />
                            @if (! empty($project['badge']))
                                <span class="projects-page__badge">{{ $project['badge'] }}</span>
                            @elseif (! empty($project['sample']))
                                <span class="projects-page__badge">Sample concept</span>
                            @endif
                        </div>
                        <div class="projects-page__body">
                            <p class="projects-page__category">{{ $categoryLabels[$project['category']] ?? $project['category'] }}</p>
                            <h2>{{ $project['title'] }}</h2>
                            <p class="projects-page__description">{{ $project['description'] }}</p>
                            @php($projectDetails = $project['technologies'] ?? $project['tags'] ?? [])
                            <div class="projects-page__highlights">
                                <p>{{ ! empty($project['technologies']) ? 'Technologies' : 'Concept highlights' }}</p>
                                <ul aria-label="Project technologies and concept highlights">
                                    @foreach ($projectDetails as $detail)
                                        <li>{{ $detail }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="projects-page__footer">
                                @if (! empty($project['url']))
                                    <a class="projects-page__link" href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">
                                        View Project <x-ui.icon name="chevron-right" :size="17" />
                                    </a>
                                @else
                                    <x-ui.enquiry-button variant="link" mode="quote" :service="$project['service']">Discuss a similar project <x-ui.icon name="chevron-right" :size="17" /></x-ui.enquiry-button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="projects-page-cta" aria-labelledby="projects-page-cta-title">
        <div class="container projects-page-cta__inner">
            <div>
                <p class="projects-page__eyebrow">HAVE SOMETHING IN MIND?</p>
                <h2 id="projects-page-cta-title">Let&rsquo;s shape your next idea.</h2>
                <p>Tell us what you want to build, improve, or automate.</p>
            </div>
            <x-ui.enquiry-button size="lg">Start a conversation</x-ui.enquiry-button>
        </div>
    </section>
@endsection