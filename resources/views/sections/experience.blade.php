<section class="experience section-pad" aria-labelledby="experience-title">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow-rule"></span>Why SORE</p>
        <h2 id="experience-title">More than just a coffee stop.</h2>
        <div class="features">
            @foreach(config('cafe.features') as [$art, $title, $copy])
                <article class="feature reveal"><img src="{{ asset('images/'.$art.'.svg') }}" width="84" height="75" alt=""><h3>{{ $title }}</h3><p>{{ $copy }}</p></article>
            @endforeach
        </div>
    </div>
</section>
