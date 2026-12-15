<section id="menu" class="menu-section section-pad" aria-labelledby="menu-title">
    <div class="container">
        <div class="menu-heading reveal">
            <div><p class="eyebrow"><span class="eyebrow-rule"></span>Signature menu</p><h2 id="menu-title">The good stuff.</h2></div>
            <div class="menu-filters" aria-label="Menu categories" role="group" hidden>
                @foreach (config('cafe.menu') as $key => $category)
                    <button type="button" data-filter="{{ $key }}" aria-controls="group-{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $category['label'] }}</button>
                @endforeach
            </div>
        </div>
        @foreach (config('cafe.menu') as $key => $category)
            <div id="group-{{ $key }}" class="product-grid" data-category="{{ $key }}" role="group" aria-label="{{ $category['label'] }}">
                @foreach ($category['items'] as [$image, $name, $description, $price])
                    <article class="product-card">
                        <div class="product-image"><img src="{{ asset('images/menu/'.$image.'.webp') }}" width="414" height="414" loading="lazy" alt="{{ $name }}"></div>
                        <div class="product-info"><span class="product-category">{{ $category['label'] }}</span><div class="product-title"><h3>{{ $name }}</h3><span class="price">RM{{ $price }}</span></div><p>{{ $description }}</p></div>
                    </article>
                @endforeach
            </div>
        @endforeach
        <p class="season-note"><x-icon name="spark" /> Our menu is a little seasonal. Visit us to discover what's new.</p>
    </div>
</section>
