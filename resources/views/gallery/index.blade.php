@extends('layouts.site')
@section('title', 'Art Gallery — Navbar')
@section('content')
<section class="page-banner"><span>OUR COLLECTION</span><h1>Anime Art Gallery</h1><p>Discover artwork made with imagination and creativity.</p></section>
<section class="gallery-page">
    <form class="gallery-tools" method="GET" action="{{ route('gallery') }}">
        <div class="filters">
            <a class="{{ !request('category') ? 'active' : '' }}" href="{{ route('gallery') }}">All Art</a>
            @foreach($categories as $category)
                <a class="{{ request('category') === $category ? 'active' : '' }}" href="{{ route('gallery', ['category' => $category]) }}">{{ $category }}</a>
            @endforeach
        </div>
        <div class="search-box"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search artwork..."><button>Search</button></div>
    </form>
    <div class="gallery-grid">
        @forelse($artworks as $art)
            <article class="gallery-card">
                <button class="image-open" type="button" data-image="{{ Storage::url($art->image_path) }}" data-title="{{ $art->title }}" data-description="{{ $art->description }}">
                    <img src="{{ Storage::url($art->image_path) }}" alt="{{ $art->title }}">
                    <span class="zoom">＋</span>
                </button>
                <div class="art-info"><span class="category-tag">{{ $art->category }}</span><h3>{{ $art->title }}</h3>@if($art->description)<p>{{ $art->description }}</p>@endif</div>
            </article>
        @empty
            <div class="empty-state"><h2>No artwork found yet</h2><p>Check back soon for new creations.</p></div>
        @endforelse
    </div>
    <div class="pagination">{{ $artworks->links() }}</div>
</section>
<div class="lightbox" id="lightbox" aria-hidden="true"><button class="lightbox-close" type="button">×</button><img src="" alt=""><div><h3></h3><p></p></div></div>
@endsection
