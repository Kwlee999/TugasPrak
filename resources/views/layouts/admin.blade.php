<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administrator') — GrabMerchant Sales</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .admin-layout{display:flex;min-height:100vh}
        .admin-sidebar{width:260px;background:var(--ink);color:#FAF8F3;padding:24px 18px;display:flex;flex-direction:column;gap:6px;flex-shrink:0}
        .admin-sidebar .brand{font-size:14px;letter-spacing:-.04em;font-weight:750;margin-bottom:4px}
        .admin-sidebar .side-label{font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.45);font-weight:700;margin:18px 10px 6px}
        .admin-sidebar a.side-link{display:block;color:rgba(255,255,255,.78);text-decoration:none;font-size:14px;font-weight:600;padding:.6rem .75rem;border-radius:10px}
        .admin-sidebar a.side-link:hover{background:rgba(255,255,255,.08);color:#fff}
        .admin-sidebar a.side-link.active{background:#fff;color:var(--ink)}
        .admin-main{flex:1;padding:28px;max-width:100%;overflow-x:auto}
        @media(max-width:820px){.admin-layout{flex-direction:column}.admin-sidebar{width:100%}.admin-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.admin-main{padding:18px}}
        .stat-num{font-size:34px;font-weight:700;letter-spacing:-.04em;line-height:1}
        .table-admin{width:100%;font-size:13.5px}
        .table-admin th{font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);text-align:left;padding:10px 12px;border-bottom:1px solid var(--line)}
        .table-admin td{padding:12px;border-bottom:1px solid var(--line);vertical-align:middle}
        .alert-success{border:1px solid #C8E6C9;background:#F1F8E9;border-radius:10px;padding:.75rem .9rem;font-size:13.5px;margin-bottom:1rem}
        .alert-danger{border:1px solid #FFCDD2;background:#FFEBEE;border-radius:10px;padding:.75rem .9rem;font-size:13.5px;margin-bottom:1rem}
        .text-error{color:#C62828;font-size:12.5px;margin-top:4px}
        .thumb{width:72px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--line);background:#EDE8E0}
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="brand">GRABMERCHANT SALES</div>
        <div style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.45)">Halaman Administrator</div>
        <nav>
            <div class="side-label">Menu Utama</div>
            <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <div class="side-label">Pengelolaan Data</div>
            <a class="side-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}" href="{{ route('admin.berita.index') }}">Artikel / Berita</a>
            <a class="side-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}" href="{{ route('admin.profil.index') }}">Profil Perusahaan</a>
            <a class="side-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}" href="{{ route('admin.layanan.index') }}">Produk / Layanan</a>
            <a class="side-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">Galeri</a>
            <div class="side-label">Laporan</div>
            <a class="side-link" href="{{ route('admin.berita.export-pdf') }}">Cetak PDF Berita</a>
            <div class="side-label">Website</div>
            <a class="side-link" href="{{ route('beranda') }}" target="_blank">Lihat Website</a>
        </nav>
        <div style="margin-top:auto;padding-top:20px">
            <div style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:8px">{{ session('user_name') }}<br><span style="font-size:12px;color:rgba(255,255,255,.45)">{{ session('user_email') }}</span></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn w-100" style="background:#fff;color:var(--ink);border-color:#fff">Logout</button>
            </form>
        </div>
    </aside>
    <main class="admin-main">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-danger">
                <strong>Periksa kembali input Anda:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
