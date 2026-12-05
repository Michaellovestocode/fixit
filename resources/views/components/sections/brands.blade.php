@php
    $brands = [
        ['name' => 'Dell', 'slug' => 'dell'],
        ['name' => 'HP', 'slug' => 'hp'],
        ['name' => 'Lenovo', 'slug' => 'lenovo'],
        ['name' => 'Apple', 'slug' => 'apple'],
        ['name' => 'ASUS', 'slug' => 'asus'],
        ['name' => 'Acer', 'slug' => 'acer'],
        ['name' => 'Microsoft', 'slug' => 'microsoft'],
        ['name' => 'Samsung', 'slug' => 'samsung'],
    ];
@endphp

<section class="home-brands section section--surface" aria-labelledby="brands-title">
    <div class="container">
        <div class="home-brands__heading">
            <p class="home-showcase__eyebrow">Laptop and technology support</p>
            <h2 id="brands-title">We work with the brands you know.</h2>
            <p>From laptops to everyday technology, get help with devices from leading manufacturers. Don&rsquo;t see your brand? Ask us.</p>
        </div>

        <ul class="home-brands__grid" aria-label="Technology brands we work with">
            @foreach ($brands as $brand)
                <li class="home-brands__item">
                    <img src="https://cdn.simpleicons.org/{{ $brand['slug'] }}" alt="" loading="lazy" width="44" height="44">
                    <span>{{ $brand['name'] }}</span>
                </li>
            @endforeach
        </ul>

        <p class="home-brands__note">Independent repair and IT support. Brand names are used only to identify compatible devices; we are not affiliated with these manufacturers.</p>
    </div>
</section>
