@extends('layouts.site')
@section('title', 'Cute3d — Anime Art Studio')
@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">✦ Welcome to</span>
        <h1>Cute3d</h1>
        <h2>Explore the world of Anime Art</h2>
        <p>Discover amazing anime, cartoon and 3D art,<br> crafted with passion and creativity.</p>
        <a class="primary-btn" href="{{ route('gallery') }}">✿ &nbsp; Explore Art <span>›</span></a>
    </div>
    <div class="hero-art" role="img" aria-label="Blue-haired anime character artwork"></div>
</section>

<section class="home-gallery">
    <div class="section-heading"><span></span><h2>✦ Anime Art Gallery ✦</h2><span></span></div>
    <p class="section-subtitle">Explore our collection of beautiful anime art</p>
    <div class="preview-grid">
        @forelse($artworks as $art)
            <a class="art-card" href="{{ route('gallery') }}">
                <img src="{{ Storage::url($art->image_path) }}" alt="{{ $art->title }}">
                <span>{{ $art->title }}</span>
            </a>
        @empty
            @for($i=1; $i<=5; $i++)
                <a class="art-card" href="{{ route('gallery') }}"><img src="{{ asset('images/sample-'.$i.'.png') }}" alt="Sample anime artwork"><span>Featured artwork</span></a>
            @endfor
        @endforelse
    </div>
    <a class="outline-btn" href="{{ route('gallery') }}">View More Art &nbsp; ›</a>
</section>
<section class="about-strip" id="about"><h2>Made for art lovers</h2><p>A colorful home for anime, cartoon and 3D creativity.</p></section>
@endsection
