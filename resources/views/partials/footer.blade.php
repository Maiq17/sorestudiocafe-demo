<footer class="footer">
    <div class="container">
        <div class="footer-main">
            <div><x-wordmark /><p>Coffee, comfort food &amp; good company.</p></div>
            <nav aria-label="Footer navigation">
                @foreach(config('cafe.navigation') as $id => $label)
                    <a href="{{ route('home') }}#{{ $id }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="footer-contact"><a href="{{ route('home') }}#contact">Instagram (demo)</a><a href="{{ route('home') }}#contact">Contact (demo)</a></div>
        </div>
        <div class="footer-base"><small>© {{ date('Y') }} SORE Studio Café. Portfolio demo.</small><span>Made for good moments, one cup at a time.</span></div>
    </div>
</footer>
