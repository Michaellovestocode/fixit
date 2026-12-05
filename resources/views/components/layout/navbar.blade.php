@php
    $isHome = request()->routeIs('home');
    $links = $isHome ? [
        ['id' => 'top', 'label' => 'Home', 'href' => route('home')],
        ['id' => 'services', 'label' => 'What we do', 'href' => route('services.index')],
        ['id' => 'about', 'label' => 'About', 'href' => route('home').'#about'],
        ['id' => 'projects', 'label' => 'Our Projects', 'href' => route('projects.index')],
        ['id' => 'contact', 'label' => 'Contact', 'href' => route('home').'#contact'],
    ] : [
        ['id' => 'top', 'label' => 'Home', 'href' => route('home')],
        ['id' => 'about', 'label' => 'About Us', 'href' => route('home').'#about'],
        ['id' => 'services', 'label' => 'What we do', 'href' => route('services.index')],
        ['id' => 'projects', 'label' => 'Our Projects', 'href' => route('projects.index')],
        ['id' => 'contact', 'label' => 'Contact', 'href' => route('home').'#contact'],
    ];
    // Which item is highlighted on first paint. On the homepage app.js updates it as you scroll.
    $current = request()->routeIs('projects.index') ? 'projects' : (request()->routeIs('services.index', 'services.show') ? 'services' : (request()->routeIs('home') ? 'top' : ''));
@endphp
<a class="home-announcement" href="{{ route('services.index') }}">Computer repair, IT support, websites, apps and automation <span aria-hidden="true">&#8599;</span></a>
<header class="navbar" data-navbar data-scrolled="false" data-open="false">
    <div class="container navbar__inner">
        <x-ui.logo tone="light" />

        <nav aria-label="Primary" class="navbar__desktop">
            <ul class="navbar__list">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="navbar__link" data-nav="{{ $link['id'] }}" @if ($current === $link['id']) aria-current="true" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            @if ($isHome)
                <a href="{{ route('projects.index') }}" class="navbar__secondary" data-nav="projects" @if ($current === 'projects') aria-current="true" @endif>Our work</a>
                <x-ui.enquiry-button mode="quote" size="sm">Get a quote</x-ui.enquiry-button>
            @else
                <x-ui.enquiry-button mode="quote" size="sm">Get a Quote</x-ui.enquiry-button>
            @endif
        </nav>

        <button type="button" class="navbar__toggle" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
            <x-ui.icon name="menu" :size="24" class="navbar__icon-open" />
            <x-ui.icon name="x" :size="24" class="navbar__icon-close" />
        </button>
    </div>

    <div id="mobile-menu" class="navbar__panel" data-nav-panel hidden>
        <nav aria-label="Mobile">
            <ul class="navbar__mobile-list">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="navbar__mobile-link" data-nav="{{ $link['id'] }}" @if ($current === $link['id']) aria-current="true" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <x-ui.enquiry-button mode="quote" size="lg" class="navbar__mobile-cta">Get a Quote</x-ui.enquiry-button>
        </nav>
    </div>
</header>
