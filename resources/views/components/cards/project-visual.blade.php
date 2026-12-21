@props(['variant' => null, 'image' => null, 'alt' => '', 'width' => 900, 'height' => 1200, 'loading' => 'lazy', 'position' => 'center'])
@if ($image)
    <img class="project-visual__image" src="{{ asset($image) }}" width="{{ $width }}" height="{{ $height }}" loading="{{ $loading }}" decoding="async" style="object-position: {{ $position }}" alt="{{ $alt }}">
@else
{{-- Decorative interface illustration used on project cards. --}}
<svg viewBox="0 0 400 260" aria-hidden="true" focusable="false">
    <rect width="400" height="260" fill="#E8EFFE"/>

    @if ($variant === 'storefront')
        <rect x="36" y="30" width="328" height="206" rx="12" fill="#fff"/>
        <path d="M36 42a12 12 0 0 1 12-12h304a12 12 0 0 1 12 12v16H36z" fill="#0F2142"/>
        <circle cx="52" cy="44" r="3.5" fill="#5B7BB8"/>
        <circle cx="64" cy="44" r="3.5" fill="#5B7BB8"/>
        <circle cx="76" cy="44" r="3.5" fill="#5B7BB8"/>
        <rect x="52" y="70" width="296" height="52" rx="8" fill="#2F6BFF"/>
        <rect x="66" y="84" width="120" height="9" rx="4.5" fill="#fff"/>
        <rect x="66" y="100" width="76" height="7" rx="3.5" fill="#BFD2FF"/>
        <rect x="282" y="84" width="52" height="24" rx="12" fill="#fff"/>
        @for ($i = 0; $i < 3; $i++)
            <g transform="translate({{ 52 + $i * 102 }} 134)">
                <rect width="92" height="90" rx="8" fill="#F1F5FF"/>
                <rect x="8" y="8" width="76" height="42" rx="5" fill="#CBDAFB"/>
                <rect x="8" y="58" width="56" height="6" rx="3" fill="#0F2142"/>
                <rect x="8" y="70" width="30" height="6" rx="3" fill="#2F6BFF"/>
            </g>
        @endfor
    @elseif ($variant === 'booking')
        <rect x="146" y="14" width="108" height="232" rx="20" fill="#0F2142"/>
        <rect x="154" y="26" width="92" height="208" rx="12" fill="#fff"/>
        <path d="M154 38a12 12 0 0 1 12-12h68a12 12 0 0 1 12 12v22h-92z" fill="#2F6BFF"/>
        <rect x="164" y="36" width="44" height="7" rx="3.5" fill="#fff"/>
        <rect x="164" y="48" width="28" height="5" rx="2.5" fill="#BFD2FF"/>
        @for ($i = 0; $i < 21; $i++)
            <circle cx="{{ 166 + ($i % 7) * 11.5 }}" cy="{{ 80 + intdiv($i, 7) * 16 }}" r="4.2" fill="{{ $i === 10 ? '#2F6BFF' : '#E1E9FB' }}"/>
        @endfor
        @for ($i = 0; $i < 3; $i++)
            <rect x="164" y="{{ 134 + $i * 22 }}" width="72" height="16" rx="8" fill="{{ $i === 1 ? '#E4ECFF' : '#F1F5FF' }}"/>
        @endfor
        <rect x="164" y="206" width="72" height="20" rx="10" fill="#0F2142"/>
        <rect x="28" y="64" width="102" height="44" rx="10" fill="#fff"/>
        <circle cx="48" cy="86" r="9" fill="#0B7F57"/>
        <path d="M44 86l3 3 6-6" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="64" y="77" width="52" height="6" rx="3" fill="#0F2142"/>
        <rect x="64" y="89" width="34" height="5" rx="2.5" fill="#9BB0D8"/>
        <rect x="270" y="150" width="102" height="44" rx="10" fill="#fff"/>
        <circle cx="290" cy="172" r="9" fill="#2F6BFF"/>
        <rect x="306" y="163" width="52" height="6" rx="3" fill="#0F2142"/>
        <rect x="306" y="175" width="34" height="5" rx="2.5" fill="#9BB0D8"/>
    @elseif ($variant === 'workflow')
        <g fill="none" stroke="#5B8CFF" stroke-width="2" stroke-linecap="round">
            <path d="M120 130C137 130 137 70 154 70"/>
            <path d="M120 130C137 130 137 190 154 190"/>
            <path d="M246 70C263 70 263 130 280 130"/>
            <path d="M246 190C263 190 263 130 280 130"/>
        </g>
        @php
            $nodes = [[28, 105, '#CBDAFB'], [154, 45, '#BFD2FF'], [154, 165, '#BFD2FF'], [280, 105, '#B6E8D2']];
        @endphp
        @foreach ($nodes as $node)
            <g transform="translate({{ $node[0] }} {{ $node[1] }})">
                <rect width="92" height="50" rx="10" fill="#fff"/>
                <rect x="10" y="13" width="24" height="24" rx="7" fill="{{ $node[2] }}"/>
                <rect x="42" y="16" width="38" height="6" rx="3" fill="#0F2142"/>
                <rect x="42" y="28" width="26" height="5" rx="2.5" fill="#9BB0D8"/>
            </g>
        @endforeach
        <circle cx="120" cy="130" r="4" fill="#2F6BFF"/>
        <circle cx="280" cy="130" r="4" fill="#2F6BFF"/>
    @elseif ($variant === 'portal')
        <rect x="30" y="26" width="340" height="214" rx="12" fill="#fff"/>
        <path d="M30 38a12 12 0 0 1 12-12h64v214H42a12 12 0 0 1-12-12z" fill="#0F2142"/>
        @for ($i = 0; $i < 5; $i++)
            <rect x="44" y="{{ 46 + $i * 22 }}" width="48" height="8" rx="4" fill="{{ $i === 0 ? '#2F6BFF' : '#3A5385' }}"/>
        @endfor
        <rect x="122" y="40" width="120" height="10" rx="5" fill="#0F2142"/>
        <rect x="122" y="58" width="80" height="6" rx="3" fill="#8EA0C4"/>
        @for ($i = 0; $i < 3; $i++)
            <g transform="translate({{ 122 + $i * 80 }} 82)">
                <rect width="72" height="46" rx="8" fill="#F1F5FF"/>
                <rect x="10" y="10" width="28" height="6" rx="3" fill="#8EA0C4"/>
                <rect x="10" y="24" width="40" height="10" rx="5" fill="{{ $i === 0 ? '#2F6BFF' : '#0F2142' }}"/>
            </g>
        @endfor
        @for ($i = 0; $i < 3; $i++)
            <g transform="translate(122 {{ 142 + $i * 30 }})">
                <rect width="232" height="22" rx="6" fill="{{ $i === 0 ? '#E4ECFF' : '#F5F8FE' }}"/>
                <circle cx="13" cy="11" r="5" fill="#CBDAFB"/>
                <rect x="28" y="8" width="90" height="6" rx="3" fill="#0F2142"/>
                <rect x="180" y="8" width="40" height="6" rx="3" fill="#9BB0D8"/>
            </g>
        @endfor
    @elseif ($variant === 'crm')
        <rect x="28" y="26" width="344" height="208" rx="12" fill="#fff"/>
        @php
            $dots = ['#2F6BFF', '#6A98FF', '#0B7F57'];
        @endphp
        @for ($i = 0; $i < 3; $i++)
            <g transform="translate({{ 42 + $i * 110 }} 40)">
                <rect width="100" height="180" rx="8" fill="#F1F5FF"/>
                <rect x="10" y="10" width="46" height="8" rx="4" fill="#0F2142"/>
                <circle cx="84" cy="14" r="6" fill="{{ $dots[$i] }}"/>
                @for ($j = 0; $j < ($i === 2 ? 2 : 3); $j++)
                    <g transform="translate(8 {{ 30 + $j * 48 }})">
                        <rect width="84" height="40" rx="6" fill="#fff"/>
                        <rect x="8" y="9" width="52" height="6" rx="3" fill="#0F2142"/>
                        <rect x="8" y="21" width="34" height="5" rx="2.5" fill="#9BB0D8"/>
                        <circle cx="70" cy="28" r="5" fill="#CBDAFB"/>
                    </g>
                @endfor
            </g>
        @endfor
    @elseif ($variant === 'field')
        <rect x="24" y="30" width="352" height="200" rx="20" fill="#0F2142"/>
        <rect x="34" y="40" width="332" height="180" rx="12" fill="#fff"/>
        <path d="M34 52a12 12 0 0 1 12-12h120v180H46a12 12 0 0 1-12-12z" fill="#F1F5FF"/>
        @for ($i = 0; $i < 4; $i++)
            <g transform="translate(44 {{ 54 + $i * 40 }})">
                <rect width="112" height="32" rx="7" fill="{{ $i === 0 ? '#2F6BFF' : '#fff' }}"/>
                <rect x="10" y="9" width="58" height="6" rx="3" fill="{{ $i === 0 ? '#fff' : '#0F2142' }}"/>
                <rect x="10" y="20" width="38" height="5" rx="2.5" fill="{{ $i === 0 ? '#BFD2FF' : '#9BB0D8' }}"/>
            </g>
        @endfor
        <rect x="176" y="50" width="180" height="120" rx="8" fill="#DCE7FD"/>
        <g fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round">
            <path d="M176 110h180"/>
            <path d="M236 50v120"/>
            <path d="M296 50v120"/>
        </g>
        <path d="M206 150L236 110L296 110L326 72" fill="none" stroke="#2F6BFF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="206" cy="150" r="6" fill="#fff" stroke="#2F6BFF" stroke-width="3"/>
        <circle cx="326" cy="72" r="7" fill="#2F6BFF"/>
        <rect x="176" y="180" width="180" height="30" rx="8" fill="#0F2142"/>
        <rect x="188" y="191" width="60" height="7" rx="3.5" fill="#fff"/>
        <rect x="290" y="188" width="54" height="14" rx="7" fill="#2F6BFF"/>
    @endif
</svg>
@endif
