<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cute3dAnime Anime Art Studio')</title>
    <meta name="description" content="Explore anime, cartoon and 3D artwork at Cute3dAnime Anime Art Studio.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">
        <img src="{{ asset('images/logo-mark.png') }}" alt="" onerror="this.style.display='none'">
        <span><b>Cute3dAnime</b><small>Anime Art Studio</small></span>
    </a>
    <nav class="nav-links">
        <a href="{{ route('home') }}">⌂ <span>Home</span></a>
        <a href="{{ route('gallery') }}">✧ <span>Gallery</span></a>
        <a href="{{ route('home') }}#about">ⓘ <span>About</span></a>
        <a href="{{ route('contact.index') }} " > ✉ <span>Contact Us</span></a>
    </nav>
    <div class="login-menu">
        <a class="login-pill" href="{{ route('admin.login') }}">♟ Login⌄</a>
        <div class="login-dropdown">
            <a href="{{ route('admin.login') }}">Admin Login</a>
        </div>
    </div>
</header>

<main>@yield('content')</main>

<footer class="footer">
    <div class="footer-wave"></div>
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="footer-logo">✧ <strong>Cute Anime</strong></div>
            <b>Anime Art Studio</b>
            <p>Art makes life more colorful ♡</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <a href="{{ route('home') }}">⌂ Home</a>
            <a href="{{ route('gallery') }}">✧ Art Gallery</a>
            <a href="{{ route('home') }}#about">ⓘ About</a>
            <a href="{{ route('contact.index') }}">✉ Contact Us</a>
        </div>
        <div>
            <h3>Follow Us</h3>
            <div class="socials"><a href="#">f</a><a href="#">♥</a><a href="#">▶</a><a href="#">◎</a></div>
        </div>
        <div class="copyright">© {{ date('Y') }} Cute3dAnime. All rights reserved.</div>
    </div>
</footer>
<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
