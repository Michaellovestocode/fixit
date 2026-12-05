@extends('layouts.app')

@section('title', $service['title'])
@section('description', $service['summary'])
@section('page', 'service')

@push('head')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site->canonical('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $site->canonical('/services')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $service['title']],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
    <section class="service-hero" aria-labelledby="service-title">
        <div class="container">
            <nav aria-label="Breadcrumb" class="service-hero__crumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('services.index') }}">What we do</a></li>
                    <li aria-current="page">{{ $service['title'] }}</li>
                </ol>
            </nav>

            <div class="service-hero__headline">
                <span class="service-hero__icon"><x-ui.icon :name="$service['icon']" :size="30" /></span>
                <h1 id="service-title" class="service-hero__title">{{ $service['title'] }}</h1>
            </div>
            <p class="service-hero__lead">{{ $service['overview'] }}</p>

            <div class="service-hero__actions">
                @if ($service['slug'] === 'computer-repair-it-support')
                    <x-ui.enquiry-button size="lg" :service="$service['slug']">Start a repair request</x-ui.enquiry-button>
                @else
                    <x-ui.enquiry-button size="lg" :service="$service['slug']">Enquire about this service</x-ui.enquiry-button>
                @endif
                <x-ui.enquiry-button size="lg" variant="outline-light" mode="quote" :service="$service['slug']">Request a quote</x-ui.enquiry-button>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="included-title">
        <div class="container service-body">
            <div>
                <h2 id="included-title" class="service-body__h2">What&rsquo;s included</h2>
                <ul class="service-body__items">
                    @foreach ($service['items'] as $item)
                        <li class="service-body__item">
                            <x-ui.icon name="check" :size="18" :stroke-width="2.5" />
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <aside class="service-body__aside" aria-labelledby="ideal-title">
                <h2 id="ideal-title" class="service-body__aside-title">Who this is for</h2>
                <ul class="service-body__ideal">
                    @foreach ($service['ideal_for'] as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </section>

    @if ($service['slug'] === 'computer-repair-it-support')
        <section class="section section--surface service-repair-guide" aria-labelledby="repair-guide-title">
            <div class="container">
                <p class="service-repair-guide__eyebrow">A CLEAR FIRST STEP</p>
                <h2 id="repair-guide-title">What happens after you request a repair?</h2>
                <ol class="service-repair-guide__steps">
                    <li><span>01</span><div><h3>Tell us about the device</h3><p>Choose the device type, add its make and model if you know it, and describe what is happening.</p></div></li>
                    <li><span>02</span><div><h3>We review the details</h3><p>We use your notes to understand the issue and prepare useful follow-up questions.</p></div></li>
                    <li><span>03</span><div><h3>Discuss the next step</h3><p>We will discuss the problem and available options before you decide how to proceed.</p></div></li>
                </ol>
                <p class="service-repair-guide__privacy">For your privacy, do not include device passwords, payment details, or sensitive personal information in your request.</p>
            </div>
        </section>
    @endif

    <section class="section section--surface" aria-labelledby="others-title">
        <div class="container">
            <h2 id="others-title" class="service-body__h2">Our other services</h2>
            <ul class="service-others">
                @foreach ($others as $other)
                    <li>
                        <a href="{{ route('services.show', $other['slug']) }}" class="service-others__link">
                            <span class="service-others__icon"><x-ui.icon :name="$other['icon']" :size="22" /></span>
                            <span class="service-others__title">{{ $other['title'] }}</span>
                            <x-ui.icon name="chevron-right" :size="20" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-sections.contact />
@endsection
