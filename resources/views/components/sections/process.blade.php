<section id="process" class="section" aria-labelledby="process-title">
    <div class="container">
        <x-ui.section-heading id="process-title" title="How we work with you">
            Whether it is a repair, a website or an automation, every project follows the same five clear
            steps.
        </x-ui.section-heading>

        <ol class="process">
            @foreach ($catalog->process() as $step)
                <li class="process__step">
                    <span class="process__num" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="process__title"><span class="sr-only">Step {{ $loop->iteration }}: </span>{{ $step['title'] }}</h3>
                    <p class="process__text">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
