@php
    $testimonials = $catalog->testimonials();
@endphp
<section id="testimonials" class="home-testimonials section section--navy" aria-labelledby="testimonials-title">
    <div class="container">
        <div class="home-testimonials__heading">
            <p class="home-testimonials__eyebrow">CLIENT FEEDBACK</p>
            <h2 id="testimonials-title">What clients say <span>matters.</span></h2>
            <p>The reviews below are fictional demo examples, not real client feedback.</p>
        </div>

        @if ($testimonials !== [])
            <ul class="home-testimonials__grid">
                @foreach ($testimonials as $testimonial)
                    <li class="home-testimonials__item">
                        <figure class="home-testimonials__card">
                            <span class="home-testimonials__mark" aria-hidden="true">&ldquo;</span>
                            <blockquote>{{ $testimonial['quote'] }}</blockquote>
                            <figcaption>
                                <strong>{{ $testimonial['name'] }}</strong>
                                @if (! empty($testimonial['sample']))
                                    <span class="home-testimonials__demo-label">DEMO REVIEW</span>
                                @endif
                                @if (! empty($testimonial['role']) || ! empty($testimonial['company']))
                                    <span>{{ collect([$testimonial['role'] ?? null, $testimonial['company'] ?? null])->filter()->implode(', ') }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="home-testimonials__empty">
                <span class="home-testimonials__empty-icon"><x-ui.icon name="quote" :size="26" /></span>
                <div>
                    <h3>No published reviews yet</h3>
                    <p>When clients choose to share feedback, their approved comments will appear here.</p>
                </div>
                <x-ui.enquiry-button variant="outline">Start a project</x-ui.enquiry-button>
            </div>
        @endif
    </div>
</section>
