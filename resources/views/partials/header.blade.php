<nav class="site-nav">
        <div class="container" style="max-width:1120px">
            <div class="d-flex align-items-center justify-content-between py-3">
                <a href="{{ route('beranda') }}" class="text-decoration-none d-flex align-items-baseline gap-2">
                    <span class="brand">GRABMERCHANT SALES</span>
                    <span class="d-none d-sm-inline" style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)">Freelance · GrabKios / GrabMerchant</span>
                </a>
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Menu">
                    <span style="font-size:12px;letter-spacing:.1em;font-weight:700">MENU</span>
                </button>
                <div class="d-none d-lg-flex align-items-center gap-1">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                    <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil Kerja</a>
                    <a class="nav-link {{ request()->routeIs('proyek') ? 'active' : '' }}" href="{{ route('proyek') }}">Layanan</a>
                    <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Modul Berita</a>
                </div>
            </div>
            <div class="collapse d-lg-none" id="navMain">
                <div class="d-flex flex-column pb-3">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                    <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil Kerja</a>
                    <a class="nav-link {{ request()->routeIs('proyek') ? 'active' : '' }}" href="{{ route('proyek') }}">Layanan</a>
                    <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Modul Berita</a>
                </div>
            </div>
        </div>
    </nav>
