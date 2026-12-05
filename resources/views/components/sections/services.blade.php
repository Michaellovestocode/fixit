<section id="services" class="section section--surface" aria-labelledby="services-title">
    <div class="container">
        <x-ui.section-heading id="services-title" title="From a failing laptop to a fully automated business">
            Four service areas that cover the equipment you rely on, the digital products your customers
            see, and the processes that run behind the scenes.
        </x-ui.section-heading>

        <div class="services-grid">
            @foreach ($catalog->services() as $service)
                <x-cards.service-card :service="$service" />
            @endforeach
        </div>
    </div>
</section>
