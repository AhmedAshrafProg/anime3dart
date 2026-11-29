@extends('admin.layout')
@section('title','Upload Artwork')
@section('crumb','Upload Artwork')
@section('content')
<div class="admin-heading"><div><span class="admin-label">NEW CONTENT</span><h1>Upload artwork</h1><p>Add a new creation to your public gallery.</p></div></div>
@include('admin.artworks.form', ['artwork' => null, 'action' => route('admin.artworks.store'), 'method' => 'POST'])
@endsection
