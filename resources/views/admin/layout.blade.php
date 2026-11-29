<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','Admin Dashboard') — Navbar</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body class="admin-body">
<aside class="admin-sidebar">
    <a class="admin-brand" href="{{ route('admin.dashboard') }}"><span>✧</span><b>Navbar</b><small>ADMIN STUDIO</small></a>
    <p class="side-caption">WORKSPACE</p>
    <a class="{{ request()->routeIs('admin.dashboard') ? 'selected' : '' }}" href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
    <a class="{{ request()->routeIs('admin.artworks.*') ? 'selected' : '' }}" href="{{ route('admin.artworks.index') }}">▧ &nbsp; Manage Gallery</a>
    <a href="{{ route('admin.contacts.index') }}"
   class="sidebar-link"> ✉ <span>Contact Messages</span></a>

    <a href="{{ route('gallery') }}" target="_blank">↗ &nbsp; View Website</a>
    <div class="sidebar-bottom"><form method="POST" action="{{ route('admin.logout') }}">@csrf<button>⇥ &nbsp; Sign out</button></form></div>
</aside>
<div class="admin-main">
    <header class="admin-topbar"><span>Navbar <b>/ @yield('crumb','Dashboard')</b></span><div>● &nbsp; {{ auth()->user()->name }}</div></header>
    <section class="admin-content">
        @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @yield('content')
    </section>
</div>
<script src="{{ asset('js/site.js') }}"></script>
</body></html>
