<header class="masthead" data-header>
    <div class="container masthead-inner">
        <x-wordmark />
        <nav class="main-nav" id="main-nav" aria-label="Main navigation">
            @foreach (config('cafe.navigation') as $id => $label)
                <a href="{{ route('home') }}#{{ $id }}" data-nav="{{ $id }}" @if($loop->first && request()->routeIs('home')) aria-current="location" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="header-actions">
            <a class="button button-primary header-visit" href="{{ route('home') }}#visit">Let's Visit <x-icon name="arrow" /></a>
            <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Open navigation">
                <x-icon name="menu" /><x-icon name="close" />
            </button>
        </div>
    </div>
</header>
