<section id="home" class="hero" aria-labelledby="hero-title">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow hero-location"><span class="location-dot"></span>Kulim, Kedah <span class="label-divider">/</span> Independent café</p>
            <h1 id="hero-title"><span>Good coffee.</span> <span>Great company.</span> <em>Always a good idea.<svg aria-hidden="true" viewBox="0 0 360 16" preserveAspectRatio="none"><path d="M4 11C88 2 248 0 356 6M125 12c72-5 139-5 192-3"/></svg></em></h1>
            <p class="hero-intro">Your little corner for good coffee, comforting bites and moments worth slowing down for.</p>
            <div class="hero-actions"><a class="button button-primary" href="#menu">Explore Our Menu <x-icon name="arrow" /></a><a class="button button-outline" href="#visit"><x-icon name="pin" /> Find Our Cafe</a></div>
        </div>
        <div class="hero-art">
            <figure class="hero-print">
                <span class="tape" aria-hidden="true"></span>
                <img src="{{ asset('images/hero.webp') }}" srcset="{{ asset('images/hero-small.webp') }} 720w, {{ asset('images/hero.webp') }} 1280w" sizes="(max-width: 760px) 88vw, 46vw" width="1280" height="960" fetchpriority="high" alt="A sage ceramic latte cup and a flaky butter croissant on a sunlit wooden table">
                <figcaption><span>Kopi &amp; croissant kind of day <span class="caption-heart">♡</span></span></figcaption>
            </figure>
            <img class="hero-stamp" src="{{ asset('images/sore-stamp.svg') }}" alt="" width="142" height="142">
            <svg class="hero-sparkles" aria-hidden="true" viewBox="0 0 70 70"><path d="M35 5c1 12 5 18 17 20-13 2-16 6-19 19-1-13-5-17-16-20 11-2 15-7 18-19Zm22 33c1 7 3 9 9 11-6 1-8 4-10 10-1-6-3-9-9-11 7-1 9-3 10-10Z"/></svg>
        </div>
    </div>
</section>
<div class="counter-strip" aria-hidden="true">
    <div class="counter-strip-inner">
        @foreach(['Specialty coffee', 'Fresh bakes', 'Comfort food', 'Good company', 'Made in Kedah'] as $phrase)
            <span>{{ $phrase }}</span><i>✳</i>
        @endforeach
    </div>
</div>
