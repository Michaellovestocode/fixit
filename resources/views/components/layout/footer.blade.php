@php
    $isHome = request()->routeIs('home');
    $quickLinks = $isHome ? [
        ['label' => 'Home', 'href' => route('home')],
        ['label' => 'What we do', 'href' => route('services.index')],
        ['label' => 'About us', 'href' => route('home').'#about'],
        ['label' => 'Our Projects', 'href' => route('projects.index')],
        ['label' => 'Contact', 'href' => route('home').'#contact'],
    ] : [
        ['label' => 'Home', 'href' => route('home')],
        ['label' => 'About Us', 'href' => route('home').'#about'],
        ['label' => 'What we do', 'href' => route('services.index')],
        ['label' => 'Our Projects', 'href' => route('projects.index')],
        ['label' => 'Our Process', 'href' => route('home').'#process'],
        ['label' => 'Contact', 'href' => route('home').'#contact'],
    ];
    $socials = $site->socialLinks();
@endphp
<footer class="footer">
    <div class="container footer__top">
        <div class="footer__brand">
            <x-ui.logo tone="light" />
            <p class="footer__about">{{ $site->tagline() }}</p>
            <div class="footer__social">
                @if ($socials !== [])
                    <ul class="footer__social-list" aria-label="Social media">
                        @foreach ($socials as $label => $url)
                            <li>
                                <a href="{{ $url }}" class="footer__social-link" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }} (opens in a new tab)">{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <span class="placeholder-text" title="Add social links in .env (SOCIAL_LINKEDIN, SOCIAL_FACEBOOK...)">[Social media links]</span>
                @endif
            </div>
        </div>

        <nav aria-label="Footer quick links" class="footer__col">
            <h2 class="footer__heading">Quick links</h2>
            <ul class="footer__links">
                @foreach ($quickLinks as $link)
                    <li><a href="{{ $link['href'] }}" class="footer__link">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-label="Footer services" class="footer__col">
            <h2 class="footer__heading">Services</h2>
            <ul class="footer__links">
                @foreach ($catalog->services() as $service)
                    <li><a href="{{ route('services.show', $service['slug']) }}" class="footer__link">{{ $service['title'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="footer__col">
            <h2 class="footer__heading">Contact</h2>
            <ul class="footer__contact-list">
                @foreach ($site->contactRows() as $row)
                    <li class="footer__contact-row">
                        <x-ui.icon :name="$row['icon']" :size="18" class="footer__contact-icon" />
                        @if ($row['href'])
                            <a href="{{ $row['href'] }}" class="footer__link" @if ($row['external']) target="_blank" rel="noopener noreferrer" @endif>{{ $row['value'] }}</a>
                        @else
                            <span @if (! $row['configured']) class="placeholder-text" title="Placeholder: set this in .env" @endif>{{ $row['value'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="footer__bottom-wrap">
        <div class="container footer__bottom">
            <p>&copy; {{ date('Y') }} {{ $site->legalName() }}. All rights reserved.</p>
            <p>Serving clients in the United States and worldwide.</p>
        </div>
    </div>
</footer>
