@extends('layouts.app')

@section('title', 'Services')
@section('description', 'Careful computer repairs, IT support, websites, mobile apps and workflow automation from one independent team.')
@section('page', 'services')

@php
    $expertise = [
        [
            'id' => 'computer-repair',
            'theme' => 'repair',
            'number' => '01',
            'title' => 'Computer Repairs & Technical Support',
            'description' => 'We provide dependable computer and laptop repair services, helping individuals and businesses keep their devices running smoothly through professional diagnostics, maintenance, and hardware solutions.',
            'image' => 'images/home/repair-soldering.webp',
            'image_alt' => 'Technician soldering a circuit board during computer repair',
            'image_label' => 'Careful diagnostics. Dependable repairs.',
            'services' => [
                ['title' => 'Laptop Repairs', 'icon' => 'wrench', 'route' => 'computer-repair-it-support'],
                ['title' => 'Desktop Computer Repairs', 'icon' => 'cpu', 'route' => 'computer-repair-it-support'],
                ['title' => 'Hardware Replacement', 'icon' => 'shield-check', 'route' => 'computer-repair-it-support'],
                ['title' => 'Laptop Screen & Keyboard Replacement', 'icon' => 'smartphone', 'route' => 'computer-repair-it-support'],
                ['title' => 'Computer Diagnostics', 'icon' => 'circle-alert', 'route' => 'computer-repair-it-support'],
                ['title' => 'Operating System Installation', 'icon' => 'layers', 'route' => 'computer-repair-it-support'],
                ['title' => 'Computer Upgrades', 'icon' => 'sparkles', 'route' => 'computer-repair-it-support'],
                ['title' => 'Troubleshooting & Technical Support', 'icon' => 'headset', 'route' => 'computer-repair-it-support'],
            ],
        ],
        [
            'id' => 'software-development',
            'theme' => 'software',
            'number' => '02',
            'title' => 'Software Development & Digital Solutions',
            'description' => 'We build modern, scalable, and user-friendly digital solutions that help businesses establish their online presence, streamline operations, and achieve their goals.',
            'image' => 'images/home/web-design.webp',
            'image_alt' => 'Web designer working at a laptop in a bright office',
            'image_label' => 'Thoughtful design. Reliable engineering.',
            'services' => [
                ['title' => 'Full-Stack Web Development', 'icon' => 'code', 'route' => 'web-design-development'],
                ['title' => 'Frontend Development', 'icon' => 'globe', 'route' => 'web-design-development'],
                ['title' => 'Backend Development', 'icon' => 'cpu', 'route' => 'web-design-development'],
                ['title' => 'Website Design & Development', 'icon' => 'sparkles', 'route' => 'web-design-development'],
                ['title' => 'Database Design & Management', 'icon' => 'layers', 'route' => 'business-automation'],
                ['title' => 'API Development & Integration', 'icon' => 'workflow', 'route' => 'business-automation'],
                ['title' => 'Custom Web Applications', 'icon' => 'smartphone', 'route' => 'web-design-development'],
                ['title' => 'Website Maintenance & Support', 'icon' => 'headset', 'route' => 'web-design-development'],
            ],
        ],
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'What We Do',
        'description' => 'Computer repairs, IT support, websites, mobile apps and workflow automation from one independent team.',
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => array_map(fn ($category) => [
                '@type' => 'ListItem',
                'name' => $category['title'],
            ], $expertise),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
    <section class="expertise-hero" aria-labelledby="expertise-title">
        <div class="container">
            <nav aria-label="Breadcrumb" class="expertise-crumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li aria-current="page">What we do</li>
                </ol>
            </nav>

            <div class="expertise-hero__content">
                <p class="expertise-eyebrow">OUR EXPERTISE</p>
                <h1 id="expertise-title">What We Do</h1>
                <h2>Technology Solutions That Move You Forward.</h2>
                <p class="expertise-hero__intro">Decipher Mo Joint provides innovative software solutions and reliable computer repair services to individuals and businesses. We combine thoughtful software development with practical hardware expertise to help you work, grow, and stay connected.</p>
                <div class="expertise-hero__actions">
                    <a href="#computer-repair" class="btn btn--primary btn--lg">Explore Our Services <x-ui.icon name="chevron-right" :size="18" /></a>
                    <x-ui.enquiry-button variant="outline-light" size="lg">Get in Touch</x-ui.enquiry-button>
                </div>
            </div>
            <x-sections.hero-visual />
        </div>
    </section>

    @foreach ($expertise as $category)
        <section id="{{ $category['id'] }}" class="expertise-category expertise-category--{{ $category['theme'] }}" aria-labelledby="{{ $category['id'] }}-title">
            <div class="container">
                <header class="expertise-category__header">
                    <div class="expertise-category__copy">
                        <p class="expertise-category__eyebrow">{{ $category['number'] }} <span aria-hidden="true">/</span> {{ $category['theme'] === 'software' ? 'SOFTWARE' : 'DEVICE CARE' }}</p>
                        <h2 id="{{ $category['id'] }}-title">{{ $category['title'] }}</h2>
                        <p>{{ $category['description'] }}</p>
                    </div>
                    <figure class="expertise-category__image">
                        <img src="{{ asset($category['image']) }}" alt="{{ $category['image_alt'] }}" width="900" height="675" loading="lazy">
                        <figcaption>{{ $category['image_label'] }}</figcaption>
                    </figure>
                </header>

                <ul class="expertise-services" aria-label="{{ $category['title'] }} services">
                    @foreach ($category['services'] as $service)
                        <li>
                            <a class="expertise-service" href="{{ route('services.show', $service['route']) }}">
                                <span class="expertise-service__icon"><x-ui.icon :name="$service['icon']" :size="22" /></span>
                                <span class="expertise-service__title">{{ $service['title'] }}</span>
                                <span class="expertise-service__arrow" aria-hidden="true"><x-ui.icon name="chevron-right" :size="17" /></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach

    <section class="expertise-cta" aria-labelledby="expertise-cta-title">
        <div class="container expertise-cta__inner">
            <div>
                <p class="expertise-eyebrow">LET&rsquo;S GET STARTED</p>
                <h2 id="expertise-cta-title">Have a technology challenge to solve?</h2>
                <p>Tell us what you need. We&rsquo;ll help you find a practical next step.</p>
            </div>
            <x-ui.enquiry-button size="lg">Get in Touch</x-ui.enquiry-button>
        </div>
    </section>
@endsection