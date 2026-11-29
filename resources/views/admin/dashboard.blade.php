@extends('admin.layout')
@section('title','Dashboard')
@section('content')
<div class="admin-heading"><div><span class="admin-label">OVERVIEW</span><h1>Dashboard</h1><p>Welcome back! Here's what's happening in your studio.</p></div><a class="primary-btn" href="{{ route('admin.artworks.create') }}">＋ Upload artwork</a></div>
<div class="stats-grid">
    <div class="stat-card"><span>▧</span><small>Total artworks</small><strong>{{ $totalArtworks }}</strong></div>
    <div class="stat-card"><span>✿</span><small>Categories</small><strong>{{ $categoryCount }}</strong></div>
    <div class="stat-card"><span>◈</span><small>Admin account</small><strong>Active</strong></div>
</div>
<div class="panel"><div class="panel-heading"><h2>Recent uploads</h2><a href="{{ route('admin.artworks.index') }}">Manage all →</a></div>
    @if($recentArtworks->isEmpty())<p class="muted">No artwork uploaded yet. Add your first image to start building the gallery.</p>@else
    <div class="recent-list">@foreach($recentArtworks as $art)<div class="recent-row"><img src="{{ Storage::url($art->image_path) }}" alt=""><div><b>{{ $art->title }}</b><small>{{ $art->category }} · {{ $art->created_at->diffForHumans() }}</small></div><a href="{{ route('admin.artworks.edit',$art) }}">Edit</a></div>@endforeach</div>
    @endif
</div>
@endsection
