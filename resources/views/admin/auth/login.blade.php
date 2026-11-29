<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login — Navbar</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body class="admin-login-page">
<div class="login-art-bg"></div>
<div class="admin-login-card">
    <a class="brand login-brand" href="{{ route('home') }}"><span class="brand-symbol">✧</span><span><b>Navbar</b><small>Anime Art Studio</small></span></a>
    <span class="admin-label">ADMINISTRATOR PORTAL</span>
    <h1>Welcome back!</h1><p>Sign in to manage your art gallery.</p>
    @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <label>Email Address</label><input type="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required autofocus>
        <label>Password</label><input type="password" name="password" placeholder="Enter your password" required>
        <label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="primary-btn full-btn">Sign In to Dashboard <span>›</span></button>
    </form>
    <a class="back-link" href="{{ route('home') }}">← Back to website</a>
</div></body></html>
