@php
    $heroImages = [
        ['title' => 'Computer repair', 'caption' => 'Careful laptop and desktop repair', 'image' => 'images/home/repair-internals.webp', 'alt' => 'Technician repairing internal computer hardware at a workbench', 'width' => 900, 'height' => 675, 'shape' => 'landscape'],
        ['title' => 'IT support', 'caption' => 'Reliable systems and network support', 'image' => 'images/home/it-support.webp', 'alt' => 'Rows of server racks and network equipment in a data center', 'width' => 900, 'height' => 1200, 'shape' => 'portrait'],
        ['title' => 'Web design', 'caption' => 'Thoughtful websites for real work', 'image' => 'images/home/web-design.webp', 'alt' => 'Professional working at a laptop in a bright office', 'width' => 900, 'height' => 900, 'shape' => 'square'],
        ['title' => 'Mobile apps', 'caption' => 'Clear, useful mobile experiences', 'image' => 'images/home/mobile-apps.webp', 'alt' => 'Hand holding a smartphone mockup for a mobile app concept', 'width' => 900, 'height' => 1200, 'shape' => 'portrait'],
        ['title' => 'Workflow automation', 'caption' => 'Connected steps with less busywork', 'image' => 'images/home/workflow-automation.webp', 'alt' => 'Professional mapping a workflow on a whiteboard', 'width' => 900, 'height' => 900, 'shape' => 'square'],
        ['title' => 'API integrations', 'caption' => 'Systems and services that work together', 'image' => 'images/home/api-integrations.webp', 'alt' => 'Close view of programming code displayed on a monitor', 'width' => 900, 'height' => 675, 'shape' => 'landscape'],
    ];
@endphp
<div class="hero-visual" role="region" aria-label="Photography representing our technology services">
    <div class="hero-visual__track">
        @foreach ($heroImages as $image)
            <article class="hero-project hero-project--{{ $image['shape'] }} {{ $loop->index % 3 === 1 ? 'hero-project--wide' : ($loop->index % 3 === 2 ? 'hero-project--compact' : '') }}" aria-label="{{ $image['title'] }}: {{ $image['caption'] }}">
                <div class="hero-project__art">
                    <x-cards.project-visual :variant="'storefront'" :image="$image['image']" :alt="$image['alt']" :width="$image['width']" :height="$image['height']" loading="eager" />
                </div>
                <div class="hero-project__caption">
                    <span>{{ $image['title'] }}</span>
                    <strong>{{ $image['caption'] }}</strong>
                </div>
            </article>
        @endforeach
        @foreach ($heroImages as $image)
            <article class="hero-project hero-project--{{ $image['shape'] }} {{ $loop->index % 3 === 1 ? 'hero-project--wide' : ($loop->index % 3 === 2 ? 'hero-project--compact' : '') }}" aria-hidden="true">
                <div class="hero-project__art">
                    <x-cards.project-visual :variant="'storefront'" :image="$image['image']" :alt="''" :width="$image['width']" :height="$image['height']" loading="lazy" />
                </div>
                <div class="hero-project__caption">
                    <span>{{ $image['title'] }}</span>
                    <strong>{{ $image['caption'] }}</strong>
                </div>
            </article>
        @endforeach
    </div>
</div>