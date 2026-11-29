@extends('admin.layout')
@section('title','Edit Artwork')
@section('crumb','Edit Artwork')
@section('content')
<div class="admin-heading"><div><span class="admin-label">EDIT CONTENT</span><h1>Edit artwork</h1><p>Update the details or replace the image.</p></div></div>
@include('admin.artworks.form', ['artwork' => $artwork, 'action' => route('admin.artworks.update',$artwork), 'method' => 'PUT'])
@endsection
