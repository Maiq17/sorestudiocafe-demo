<section id="gallery" class="gallery section-pad" aria-labelledby="gallery-title">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow-rule"></span>Photo diary</p>
        <h2 id="gallery-title">A look inside SORE.</h2>
        <div class="gallery-grid">
            @foreach (config('cafe.gallery') as [$image, $title, $alt])
                <a class="gallery-item" href="{{ asset('images/lifestyle/'.$image.'.webp') }}" data-gallery data-caption="{{ $title }}" aria-label="View photo — {{ $title }}">
                    <img loading="lazy" src="{{ asset('images/lifestyle/'.$image.'.webp') }}" alt="{{ $alt }}"><span class="gallery-label">{{ $title }}</span><span class="expand-icon"><x-icon name="expand" /></span>
                </a>
            @endforeach
        </div>
    </div>
    <dialog class="lightbox" aria-labelledby="lightbox-title"><div class="lightbox-head"><h3 id="lightbox-title">Photo diary</h3><button class="icon-button" type="button" data-close aria-label="Close photo"><x-icon name="close" /></button></div><img class="lightbox-image" alt=""><div class="lightbox-nav"><button type="button" class="icon-button" data-previous aria-label="Previous photo"><x-icon name="arrow" /></button><span data-photo-position></span><button type="button" class="icon-button" data-next aria-label="Next photo"><x-icon name="arrow" /></button></div></dialog>
</section>
