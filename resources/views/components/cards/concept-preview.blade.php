@props(['project'])
<div class="concept-preview concept-preview--{{ $project['preview_theme'] }}" aria-hidden="true">
    <div class="concept-preview__browser"><i></i><i></i><i></i><span>www.{{ strtolower(str_replace(' ', '', $project['preview_brand'])) }}.com</span></div>
    <div class="concept-preview__page">
        <header class="concept-preview__nav">
            <strong>{{ $project['preview_brand'] }}</strong>
            <span>ABOUT&nbsp;&nbsp;&nbsp; SERVICES&nbsp;&nbsp;&nbsp; CONTACT</span>
            <b>LET'S TALK</b>
        </header>
        <div class="concept-preview__hero">
            <div class="concept-preview__copy">
                <p>{{ $project['preview_eyebrow'] }}</p>
                <h4>{{ str_replace('\\n', ' ', $project['preview_headline']) }}</h4>
                <span>{{ $project['preview_button'] }} <b aria-hidden="true">+</b></span>
            </div>
            <div class="concept-preview__art" aria-hidden="true">
                <div class="concept-preview__art-shape"></div>
                <div class="concept-preview__art-card"><i></i><i></i><i></i></div>
            </div>
        </div>
        <footer class="concept-preview__footer"><span>DESIGNED FOR YOUR NEXT CHAPTER</span><b>SCROLL TO DISCOVER</b></footer>
    </div>
</div>
