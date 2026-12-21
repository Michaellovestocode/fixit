<div class="hero-ecosystem" aria-hidden="true">
    <svg viewBox="0 0 640 500" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
        <defs>
            <linearGradient id="ecosystem-line" x1="100" y1="140" x2="560" y2="390" gradientUnits="userSpaceOnUse">
                <stop stop-color="#5E8BFF" />
                <stop offset=".55" stop-color="#9A7CFF" />
                <stop offset="1" stop-color="#48D4D0" />
            </linearGradient>
            <linearGradient id="ecosystem-panel" x1="0" y1="0" x2="1" y2="1">
                <stop stop-color="#24344D" stop-opacity=".84" />
                <stop offset="1" stop-color="#111A2A" stop-opacity=".76" />
            </linearGradient>
            <linearGradient id="ecosystem-screen" x1="0" y1="0" x2="1" y2="1">
                <stop stop-color="#1C2D49" />
                <stop offset="1" stop-color="#101A2B" />
            </linearGradient>
            <filter id="ecosystem-shadow" x="-30%" y="-30%" width="160%" height="170%">
                <feGaussianBlur in="SourceAlpha" stdDeviation="9" />
                <feOffset dy="12" />
                <feComponentTransfer><feFuncA type="linear" slope=".28" /></feComponentTransfer>
                <feMerge><feMergeNode /><feMergeNode in="SourceGraphic" /></feMerge>
            </filter>
            <pattern id="ecosystem-grid" width="32" height="32" patternUnits="userSpaceOnUse">
                <path d="M32 0H0V32" stroke="#8298C0" stroke-opacity=".11" />
            </pattern>
        </defs>

        <ellipse cx="330" cy="245" rx="245" ry="205" fill="#3563E9" fill-opacity=".10" />
        <path d="M38 35H602V465H38z" fill="url(#ecosystem-grid)" opacity=".8" />
        <g stroke="url(#ecosystem-line)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" opacity=".85">
            <path d="M255 148H302C318 148 318 127 334 127H371" />
            <path d="M430 196V246C430 260 416 266 402 266H350" />
            <path d="M244 335H286C301 335 302 313 319 313H359" />
            <path d="M493 331H536V214" />
        </g>
        <g fill="#91A6FF">
            <circle cx="302" cy="148" r="4" /><circle cx="334" cy="127" r="4" />
            <circle cx="430" cy="246" r="4" /><circle cx="286" cy="335" r="4" />
            <circle cx="319" cy="313" r="4" /><circle cx="536" cy="214" r="4" />
        </g>

        <g class="hero-ecosystem__panel hero-ecosystem__panel--systems" filter="url(#ecosystem-shadow)">
            <rect x="48" y="75" width="224" height="142" rx="14" fill="url(#ecosystem-panel)" stroke="#7183A2" stroke-opacity=".55" />
            <text x="68" y="101" fill="#E7EEFF" font-size="13" font-weight="600">Connected systems</text>
            <text x="68" y="123" fill="#94A6C5" font-size="10">Everything working together</text>
            <path d="M70 183C91 179 96 157 113 163C129 169 137 144 154 151C170 158 183 130 199 139C216 148 224 128 246 132" stroke="#69D7D0" stroke-width="3" stroke-linecap="round" />
            <path d="M70 188H250" stroke="#7487A9" stroke-opacity=".22" />
        </g>

        <g class="hero-ecosystem__panel hero-ecosystem__panel--hardware" filter="url(#ecosystem-shadow)">
            <rect x="374" y="51" width="214" height="156" rx="14" fill="url(#ecosystem-panel)" stroke="#7183A2" stroke-opacity=".55" />
            <text x="394" y="78" fill="#E7EEFF" font-size="13" font-weight="600">Hardware &amp; support</text>
            <rect x="394" y="94" width="78" height="54" rx="8" fill="url(#ecosystem-screen)" stroke="#536A90" />
            <rect x="402" y="102" width="62" height="38" rx="4" fill="#16263E" />
            <path d="M413 132V117L422 111L431 122L440 108L453 115" stroke="#67D5D0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M420 152H446L451 157H415L420 152Z" fill="#7286A7" />
            <rect x="486" y="96" width="80" height="52" rx="8" fill="#18263A" stroke="#435979" />
            <circle cx="501" cy="111" r="4" fill="#6D9AFF" /><circle cx="515" cy="111" r="4" fill="#54CFC4" />
            <path d="M498 130H552" stroke="#687B9B" stroke-width="4" stroke-linecap="round" />
            <path d="M498 140H536" stroke="#9A83FF" stroke-width="4" stroke-linecap="round" />
            <text x="394" y="180" fill="#9AAAC4" font-size="10">Repair · care · guidance</text>
        </g>

        <g class="hero-ecosystem__panel hero-ecosystem__panel--apps" filter="url(#ecosystem-shadow)">
            <rect x="82" y="270" width="208" height="162" rx="14" fill="url(#ecosystem-panel)" stroke="#7183A2" stroke-opacity=".55" />
            <text x="102" y="298" fill="#E7EEFF" font-size="13" font-weight="600">Web &amp; mobile apps</text>
            <rect x="102" y="314" width="168" height="94" rx="8" fill="url(#ecosystem-screen)" stroke="#435979" />
            <path d="M102 330H270" stroke="#435979" />
            <circle cx="114" cy="322" r="2.5" fill="#F38D8D" /><circle cx="124" cy="322" r="2.5" fill="#F4C46B" /><circle cx="134" cy="322" r="2.5" fill="#68D4B2" />
            <path d="M117 350L125 356L117 362M138 363H153M164 350L172 356L164 362" stroke="#75A6FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M116 382H220M116 391H188" stroke="#7385A4" stroke-width="3" stroke-linecap="round" opacity=".58" />
        </g>

        <g class="hero-ecosystem__panel hero-ecosystem__panel--workflow" filter="url(#ecosystem-shadow)">
            <rect x="343" y="273" width="242" height="162" rx="14" fill="url(#ecosystem-panel)" stroke="#7183A2" stroke-opacity=".55" />
            <text x="363" y="301" fill="#E7EEFF" font-size="13" font-weight="600">Workflow automation</text>
            <path d="M402 348H430M486 348H515M458 371V389" stroke="url(#ecosystem-line)" stroke-width="2" stroke-linecap="round" />
            <rect x="364" y="329" width="78" height="38" rx="8" fill="#1B2C45" stroke="#526A90" />
            <rect x="435" y="329" width="78" height="38" rx="8" fill="#1B2C45" stroke="#526A90" />
            <rect x="506" y="329" width="58" height="38" rx="8" fill="#1B2C45" stroke="#526A90" />
            <rect x="426" y="386" width="78" height="32" rx="8" fill="#1B2C45" stroke="#526A90" />
            <circle cx="379" cy="348" r="5" fill="#6EA0FF" /><circle cx="450" cy="348" r="5" fill="#9B82FF" />
            <circle cx="521" cy="348" r="5" fill="#53D1C5" /><circle cx="441" cy="402" r="5" fill="#53D1C5" />
            <path d="M390 348H430M461 348H486M532 348H552M452 402H486" stroke="#AAB8D2" stroke-width="3" stroke-linecap="round" opacity=".6" />
        </g>
    </svg>
</div>
