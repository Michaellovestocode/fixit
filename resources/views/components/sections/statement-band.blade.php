@php
    $capabilities = ['Computer repair', 'IT support', 'Web design', 'Mobile apps', 'Workflow automation', 'API integrations'];
    $platforms = $catalog->platforms();
    $platformLogos = [
        'Windows' => ['slug' => 'windows', 'color' => '0078D4'],
        'macOS' => ['slug' => 'apple', 'color' => '111111'],
        'Linux' => ['slug' => 'linux', 'color' => 'FCC624'],
        'Android' => ['slug' => 'android', 'color' => '3DDC84'],
        'iOS' => ['slug' => 'apple', 'color' => '111111'],
    ];
@endphp
<section id="services" class="statement" aria-label="Capabilities and platforms">
    <div id="capabilities" class="container statement__inner">
        <ul class="statement__chips" aria-label="What we do">
            @foreach ($capabilities as $capability)
                <li class="statement__chip">{{ $capability }}</li>
            @endforeach
            @for ($copy = 1; $copy < 4; $copy++)
                @foreach ($capabilities as $capability)
                    <li class="statement__chip" aria-hidden="true">{{ $capability }}</li>
                @endforeach
            @endfor
        </ul>
        <ul class="statement__chips statement__chips--platforms" aria-label="Platforms we support">
            @foreach ($platforms as $platform)
                <li class="statement__chip statement__chip--platform">
                    <span class="statement__platform-logo">
                        @if ($platform === 'Windows')
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" aria-hidden="true"><path fill="#0078D4" d="M1 3.5 10.5 2v9H1V3.5Zm11-1.7L23 0v11H12V1.8ZM1 12.8h9.5v9L1 20.3v-7.5Zm11 0h11V24l-11-1.6V12.8Z"/></svg>
                        @elseif (isset($platformLogos[$platform]))
                            <img src="https://cdn.simpleicons.org/{{ $platformLogos[$platform]['slug'] }}/{{ $platformLogos[$platform]['color'] }}" alt="" loading="lazy" width="32" height="32">
                        @else
                            <x-ui.icon name="globe" :size="32" />
                        @endif
                    </span>
                    <span>{{ $platform }}</span>
                </li>
            @endforeach
            @for ($copy = 1; $copy < 4; $copy++)
                @foreach ($platforms as $platform)
                    <li class="statement__chip statement__chip--platform" aria-hidden="true">
                        <span class="statement__platform-logo">
                            @if ($platform === 'Windows')
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" aria-hidden="true"><path fill="#0078D4" d="M1 3.5 10.5 2v9H1V3.5Zm11-1.7L23 0v11H12V1.8ZM1 12.8h9.5v9L1 20.3v-7.5Zm11 0h11V24l-11-1.6V12.8Z"/></svg>
                            @elseif (isset($platformLogos[$platform]))
                                <img src="https://cdn.simpleicons.org/{{ $platformLogos[$platform]['slug'] }}/{{ $platformLogos[$platform]['color'] }}" alt="" loading="lazy" width="32" height="32">
                            @else
                                <x-ui.icon name="globe" :size="32" />
                            @endif
                        </span>
                        <span>{{ $platform }}</span>
                    </li>
                @endforeach
            @endfor
        </ul>
    </div>
</section>
