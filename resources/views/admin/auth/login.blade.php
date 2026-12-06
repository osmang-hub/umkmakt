<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk Admin — SCAN UMKM AKT</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="admin-login-page"><main class="login-card"><a class="login-brand" href="{{ route('home') }}"><img src="{{ asset('images/scan-umkm-logo.png') }}" alt=""><span>SCAN UMKM AKT<small>Panel Administrator</small></span></a><p class="eyebrow">Selamat datang kembali</p><h1>Masuk admin</h1><p class="login-intro">Kelola direktori UMKM Antasan Kecil Timur.</p>
    @if($errors->any())<div class="notice notice-error">Username atau kata sandi tidak sesuai.</div>@endif
    @if(session('status'))<div class="notice">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('login.store') }}" class="form-stack">@csrf<label>Username admin<input type="text" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus></label><label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label><button class="button button-blue" type="submit">Masuk ke panel <span>→</span></button></form>
    <a class="login-back" href="{{ route('umkm.index') }}">← Kembali ke direktori publik</a>
</main></body></html>
