@extends('layouts.site')
@section('title', 'Page not found | SORE Studio Café')
@section('content')
<main id="main" class="error-page container"><img src="{{ asset('images/sore-stamp.svg') }}" alt="" width="120" height="120"><p class="eyebrow">Error 404</p><h1>Lost on the way?</h1><p>We couldn't find that page. The coffee is back this way.</p><a class="button button-primary" href="{{ route('home') }}">Back to SORE <x-icon name="arrow" /></a></main>
@endsection
