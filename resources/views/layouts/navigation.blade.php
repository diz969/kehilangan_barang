<div class="lf-backdrop" x-cloak x-show="menu" @click="menu=false"></div>
<aside id="lf-sidebar" class="lf-sidebar" :class="{ 'lf-sidebar-open': menu }" aria-label="Navigasi utama">
    <a class="lf-brand" href="{{ route('laporan.index') }}"><x-application-logo class="lf-logo"/><span>Lost & Found<small>KAMPUS</small></span></a>
    <div class="lf-side-section">PENCARIAN</div>
    <nav class="lf-nav">
        <a @class(['lf-nav-item','is-active'=>request()->routeIs('laporan.index','laporan.show')]) href="{{ route('laporan.index') }}"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg> Semua Laporan</a>
        @auth <a @class(['lf-nav-item','is-active'=>request()->routeIs('laporan.create')]) href="{{ route('laporan.create') }}"><svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 12h8m-4-4v8"/></svg> Buat Laporan</a> @endauth
        <a @class(['lf-nav-item','is-active'=>request()->routeIs('panduan')]) href="{{ route('panduan') }}"><svg viewBox="0 0 24 24"><path d="M12 6c-3-2-6-2-9-1v13c3-1 6-1 9 1 3-2 6-2 9-1V5c-3-1-6-1-9 1zm0 0v13"/></svg> Panduan</a>
        <a @class(['lf-nav-item','is-active'=>request()->routeIs('tentang')]) href="{{ route('tentang') }}"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg> Tentang</a>
    </nav>
    @auth
        @if(auth()->user()->isPetugas())
        <div class="lf-side-section">PANEL PETUGAS</div><nav class="lf-nav">
            <a @class(['lf-nav-item','is-active'=>request()->routeIs('petugas.laporan.*')]) href="{{ route('petugas.laporan.index') }}"><svg viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="16" rx="2"/><path d="m8 12 3 3 5-6"/></svg> Verifikasi Laporan</a>
            <a @class(['lf-nav-item','is-active'=>request()->routeIs('petugas.klaim.*')]) href="{{ route('petugas.klaim.index') }}"><svg viewBox="0 0 24 24"><path d="M4 7h16v13H4zM8 7V4h8v3M8 13h8m-4-3v6"/></svg> Kelola Klaim</a>
        </nav>@endif
        <div class="lf-side-bottom"><div class="lf-side-section">AKUN</div><nav class="lf-nav"><a @class(['lf-nav-item','is-active'=>request()->routeIs('profile.*')]) href="{{ route('profile.edit') }}"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg> Profil</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="lf-nav-item" type="submit"><svg viewBox="0 0 24 24"><path d="M10 4H5v16h5m5-12 4 4-4 4m4-4H9"/></svg> Keluar</button></form></nav></div>
    @else <div class="lf-side-bottom"><div class="lf-side-section">AKUN</div><nav class="lf-nav"><a class="lf-nav-item" href="{{ route('login') }}">Masuk</a><a class="lf-nav-item" href="{{ route('register') }}">Daftar Akun</a></nav></div> @endauth
</aside>
