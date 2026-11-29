@extends('admin.layout')
@section('title','Manage Gallery')
@section('crumb','Manage Gallery')
@section('content')
<div class="admin-heading"><div><span class="admin-label">CONTENT</span><h1>Manage Gallery</h1><p>Upload, edit or remove artwork from your public gallery.</p></div><a class="primary-btn" href="{{ route('admin.artworks.create') }}">＋ Add artwork</a></div>
<div class="panel table-panel"><table><thead><tr><th>Artwork</th><th>Category</th><th>Added</th><th>Actions</th></tr></thead><tbody>
@forelse($artworks as $art)<tr><td><div class="table-art"><img src="{{ Storage::url($art->image_path) }}" alt=""><b>{{ $art->title }}</b></div></td><td><span class="category-tag">{{ $art->category }}</span></td><td>{{ $art->created_at->format('M d, Y') }}</td><td><div class="row-actions"><a href="{{ route('admin.artworks.edit',$art) }}">Edit</a><form method="POST" action="{{ route('admin.artworks.destroy',$art) }}" onsubmit="return confirm('Delete this artwork permanently?')">@csrf @method('DELETE')<button class="danger-link">Delete</button></form></div></td></tr>@empty<tr><td colspan="4">No artwork uploaded yet.</td></tr>@endforelse
</tbody></table><div class="pagination">{{ $artworks->links() }}</div></div>
@endsection
