@extends('layouts.site')

@section('content')
<main id="main">
    @include('sections.hero')
    @include('sections.story')
    @include('sections.menu')
    @include('sections.experience')
    @include('sections.gallery')
    @include('sections.visit')
</main>
@endsection
