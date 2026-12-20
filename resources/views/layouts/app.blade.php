<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lost & Found Kampus</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="lf-body" x-data="{ menu: false }" @keydown.escape.window="menu = false">
    @include('layouts.navigation')
    <div class="lf-main">
        <header class="lf-top">
            <div class="lf-top-left"><button type="button" class="lf-menu" @click="menu = !menu" :aria-expanded="menu.toString()" aria-controls="lf-sidebar" aria-label="Buka menu"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><span class="lf-top-context">Layanan Kampus <span>/</span> Lost & Found</span></div>
            @auth <a class="lf-account" href="{{ route('profile.edit') }}"><span class="lf-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span><span class="lf-account-text">{{ auth()->user()->name }}<small>{{ auth()->user()->isPetugas() ? 'Petugas' : 'Pelapor' }}</small></span></a>
            @else <a class="lf-button lf-outline" href="{{ route('login') }}">Masuk</a> @endauth
        </header>
        <main class="lf-content" id="main-content">
            @isset($header)<div class="lf-page-head">{{ $header }}</div>@endisset
            @if(session('success'))<div class="lf-notice" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="lf-error" role="alert"><strong>Periksa kembali isian.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            {{ $slot }}
        </main>
        <footer class="lf-footer">Lost & Found Kampus <span>·</span> Layanan kehilangan dan temuan</footer>
    </div>
</body>
</html>
