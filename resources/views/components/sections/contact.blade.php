@if (request()->routeIs('home'))
    @php($ctaProject = $catalog->projects()[1] ?? ($catalog->projects()[0] ?? null))
    <section id="contact" class="section home-contact" aria-labelledby="contact-title">
        <div class="container home-contact__layout">
            <div class="home-contact__copy">
                <p class="home-showcase__eyebrow">Start a conversation</p>
                <h2 id="contact-title">Turn your next idea into something real.</h2>
                <p class="home-contact__lead">Tell us what you want to build or fix. We&rsquo;ll get back to you with clear next steps.</p>
                <x-forms.contact-form />
            </div>
            @if ($ctaProject)
                <div class="home-contact__visual" aria-hidden="true">
                    <x-cards.project-visual :variant="$ctaProject['visual']" image="images/home/technology-people.webp" alt="" :width="900" :height="1200" loading="lazy" />
                    <span>{{ $ctaProject['category'] }} concept preview</span>
                </div>
            @endif
        </div>
    </section>
@else
    <section id="contact" class="section section--navy" aria-labelledby="contact-title">
        <div class="container contact">
            <div>
                <x-ui.section-heading id="contact-title" title="Tell us what you need" tone="dark">
                    Describe your project or the problem you&rsquo;re facing. We&rsquo;ll reply by email with next
                    steps, and the first conversation is free.
                </x-ui.section-heading>

                <ul class="contact__rows">
                    @foreach ($site->contactRows() as $row)
                        <li class="contact__row">
                            <span class="contact__row-icon"><x-ui.icon :name="$row['icon']" :size="20" /></span>
                            <div>
                                <p class="contact__row-label">{{ $row['label'] }}</p>
                                @if ($row['href'])
                                    <a href="{{ $row['href'] }}" class="contact__row-link" @if ($row['external']) target="_blank" rel="noopener noreferrer" @endif>{{ $row['value'] }}</a>
                                @else
                                    <p class="contact__row-value {{ $row['configured'] ? '' : 'placeholder-text' }}" @if (! $row['configured']) title="Placeholder: set this in .env" @endif>{{ $row['value'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <x-forms.contact-form />
        </div>
    </section>
@endif
