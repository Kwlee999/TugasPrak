@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-1">
    <div>
        <div class="label mb-2">Dashboard</div>
        <h1 style="font-family:'Newsreader',serif;font-size:clamp(26px,3.5vw,38px);letter-spacing:-.03em;line-height:1" class="mb-0">Ringkasan <span style="font-style:italic">Sistem</span></h1>
    </div>
    <a href="{{ route('admin.berita.export-pdf') }}" class="btn btn-dark">Cetak Report PDF Berita</a>
</div>
<div class="rule my-4"></div>

<div class="row g-3">
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.berita.index') }}" class="card p-4 d-block text-decoration-none h-100">
            <div class="label mb-2">Artikel / Berita</div>
            <div class="stat-num">{{ $totalBerita }}</div>
            <div style="font-size:13px;color:var(--muted)" class="mt-1">data berita terbit</div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.profil.index') }}" class="card p-4 d-block text-decoration-none h-100">
            <div class="label mb-2">Profil Perusahaan</div>
            <div class="stat-num">{{ $totalProfil }}</div>
            <div style="font-size:13px;color:var(--muted)" class="mt-1">data profil</div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.layanan.index') }}" class="card p-4 d-block text-decoration-none h-100">
            <div class="label mb-2">Produk / Layanan</div>
            <div class="stat-num">{{ $totalLayanan }}</div>
            <div style="font-size:13px;color:var(--muted)" class="mt-1">layanan tersedia</div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.galeri.index') }}" class="card p-4 d-block text-decoration-none h-100">
            <div class="label mb-2">Galeri</div>
            <div class="stat-num">{{ $totalGaleri }}</div>
            <div style="font-size:13px;color:var(--muted)" class="mt-1">foto galeri</div>
        </a>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div style="font-weight:700">Berita Terbaru</div>
                <a href="{{ route('admin.berita.index') }}" class="text-decoration-none" style="font-size:13px;font-weight:700">Kelola →</a>
            </div>
            @forelse($beritaTerbaru as $berita)
                <div class="d-flex justify-content-between gap-3 py-2" style="border-bottom:1px solid var(--line)">
                    <div>
                        <div style="font-size:14px;font-weight:600">{{ $berita->judul }}</div>
                        <div style="font-size:12.5px;color:var(--muted)">{{ $berita->kategori }} · {{ $berita->created_at->format('d M Y') }}</div>
                    </div>
                    <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-ghost flex-shrink-0" style="padding:.35rem .8rem">Ubah</a>
                </div>
            @empty
                <p class="mb-0" style="font-size:13.5px;color:var(--muted-2)">Belum ada berita.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4" style="background:var(--ink);color:#FAF8F3;border-color:var(--ink)">
            <div class="label mb-2" style="color:rgba(255,255,255,.6)">Aksi Cepat</div>
            <div class="d-flex flex-column gap-2 mt-2">
                <a href="{{ route('admin.berita.create') }}" class="btn" style="background:#fff;color:var(--ink);border-color:#fff">+ Tambah Berita</a>
                <a href="{{ route('admin.layanan.create') }}" class="btn" style="background:#fff;color:var(--ink);border-color:#fff">+ Tambah Layanan</a>
                <a href="{{ route('admin.galeri.create') }}" class="btn" style="background:#fff;color:var(--ink);border-color:#fff">+ Tambah Galeri</a>
                <a href="{{ route('admin.profil.create') }}" class="btn" style="background:#fff;color:var(--ink);border-color:#fff">+ Tambah Profil</a>
            </div>
        </div>
    </div>
</div>
@endsection
