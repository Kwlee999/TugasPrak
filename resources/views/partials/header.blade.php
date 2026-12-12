<nav class="site-nav">
        <div class="container" style="max-width:1120px">
            <div class="d-flex align-items-center justify-content-between py-3">
                <a href="{{ route('beranda') }}" class="text-decoration-none d-flex align-items-baseline gap-2">
                    <span class="brand">GRABMERCHANT SALES</span>
                    <span class="d-none d-sm-inline" style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)">Freelance · GrabKios / GrabMerchant</span>
                </a>
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Menu" aria-controls="navMain" aria-expanded="false">
                    <span aria-hidden="true" style="font-size:14px;line-height:1">☰</span>
                    <span style="font-size:12px;letter-spacing:.1em;font-weight:700">MENU</span>
                </button>
                <div class="nav-right d-none d-lg-flex align-items-center" style="gap:1rem">
                    <div class="d-flex align-items-center" style="gap:2px">
                        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" @if(request()->routeIs('beranda')) aria-current="page" @endif href="{{ route('beranda') }}">Beranda</a>
                        <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" @if(request()->routeIs('profil')) aria-current="page" @endif href="{{ route('profil') }}">Profil Kerja</a>
                        <a class="nav-link {{ request()->routeIs('proyek') ? 'active' : '' }}" @if(request()->routeIs('proyek')) aria-current="page" @endif href="{{ route('proyek') }}">Layanan</a>
                        <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif href="{{ route('berita.index') }}">Modul Berita</a>
                        <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" @if(request()->routeIs('galeri')) aria-current="page" @endif href="{{ route('galeri') }}">Galeri</a>
                    </div>
                    <span class="nav-divider" aria-hidden="true"></span>
                    @if(session()->has('user_id'))
                        <span class="nav-user" title="{{ session('user_name') }}">{{ session('user_name') }}</span>
                        <a class="nav-cta" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @else
                        <a class="nav-cta" href="{{ route('login') }}">Login Admin</a>
                    @endif
                </div>
            </div>
            <div class="collapse d-lg-none" id="navMain">
                <div class="nav-mobile d-flex flex-column pt-1 pb-3">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" @if(request()->routeIs('beranda')) aria-current="page" @endif href="{{ route('beranda') }}">Beranda</a>
                    <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" @if(request()->routeIs('profil')) aria-current="page" @endif href="{{ route('profil') }}">Profil Kerja</a>
                    <a class="nav-link {{ request()->routeIs('proyek') ? 'active' : '' }}" @if(request()->routeIs('proyek')) aria-current="page" @endif href="{{ route('proyek') }}">Layanan</a>
                    <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif href="{{ route('berita.index') }}">Modul Berita</a>
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" @if(request()->routeIs('galeri')) aria-current="page" @endif href="{{ route('galeri') }}">Galeri</a>
                    <div class="rule my-2"></div>
                    @if(session()->has('user_id'))
                        <span class="nav-user mb-2" title="{{ session('user_name') }}">{{ session('user_name') }}</span>
                        <a class="nav-cta d-flex w-100" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @else
                        <a class="nav-cta d-flex w-100" href="{{ route('login') }}">Login Admin</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>
