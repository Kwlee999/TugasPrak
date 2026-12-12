@extends('layouts.app')
@section('title', 'Modul Berita — Kerja Freelance Sales GrabMerchant')
@section('content')
<div class="container" style="max-width:1120px">
    <div class="pt-4 pt-lg-5 pb-4">
        <div class="label mb-3">Freelance / Paruh Waktu — Sales GrabKios & GrabMerchant</div>
        <div class="row g-4 align-items-end">
            <div class="col-lg-8">
                <h1 style="font-family:'Newsreader',serif;font-size:clamp(32px,5vw,54px);line-height:.95;letter-spacing:-.04em;font-weight:400">
                    Bantu toko<br>
                    <span style="font-style:italic;font-weight:400">tumbuh bersama</span><br>
                    GrabMerchant.
                </h1>
            </div>
            <div class="col-lg-4">
                <p class="mb-3" style="font-size:15px;line-height:1.65;color:var(--muted-2)">Saya freelance Sales GrabKios / GrabMerchant. Tugas saya membantu toko bergabung jadi Merchant Grab, mengedukasi fitur baru di aplikasi GrabMerchant, dan mempromosikan Iklan Pencarian & Iklan Gambar.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('berita.index') }}" class="btn btn-dark">Lihat Berita Merchant</a>
                    <a href="{{ route('profil') }}" class="btn btn-ghost">Tentang Kerjaaku</a>
                </div>
            </div>
        </div>
    </div>

    <div class="rule"></div>

    <div class="row g-0 py-4" style="border-bottom:1px solid var(--line)">
        <div class="col-6 col-lg-3 py-3" style="border-right:1px solid var(--line)">
            <div class="label">Merchant didampingi</div>
            <div style="font-size:28px;letter-spacing:-.04em;font-weight:700">120+</div>
            <div style="font-size:13px;color:var(--muted)">Toko & UMKM terafiliasi</div>
        </div>
        <div class="col-6 col-lg-3 py-3 ps-3 ps-lg-4" style="border-right:1px solid var(--line)">
            <div class="label">Edukasi fitur</div>
            <div style="font-size:28px;letter-spacing:-.04em;font-weight:700">Bulanan</div>
            <div style="font-size:13px;color:var(--muted)">Update terbaru GrabMerchant</div>
        </div>
        <div class="col-6 col-lg-3 py-3 ps-lg-4" style="border-right:1px solid var(--line)">
            <div class="label">Fokus iklan</div>
            <div style="font-size:28px;letter-spacing:-.04em;font-weight:700">Ads & Ai</div>
            <div style="font-size:13px;color:var(--muted)">Pencarian & Gambar</div>
        </div>
        <div class="col-6 col-lg-3 py-3 ps-3 ps-lg-4">
            <div class="label">Status kerja</div>
            <div style="font-size:28px;letter-spacing:-.04em;font-weight:700">Freelance</div>
            <div style="font-size:13px;color:var(--muted)">Paruh waktu — fleksibel</div>
        </div>
    </div>

    <div class="row g-4 py-5">
        <div class="col-lg-4">
            <div class="label mb-2">Apa yang saya kerjakan</div>
            <h2 style="font-size:22px;letter-spacing:-.03em;line-height:1.2">Bukan sekadar daftar.<br>Tapi toko yang aktif jualan.</h2>
        </div>
        <div class="col-lg-8">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card p-3 h-100">
                        <div class="label mb-2">01 — Akuisisi Merchant</div>
                        <div style="font-weight:600;line-height:1.3">Ajak toko gabung GrabMerchant</div>
                        <div class="mt-2" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">Bantu registrasi, verifikasi, dan aktivasi toko sampai siap terima pesanan.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-3 h-100">
                        <div class="label mb-2">02 — Edukasi Fitur</div>
                        <div style="font-weight:600;line-height:1.3">Dampingi pakai aplikasi</div>
                        <div class="mt-2" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">Jelaskan fitur baru GrabMerchant: kelola menu, jam operasional, promo, dan laporan.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-3 h-100">
                        <div class="label mb-2">03 — GrabAds</div>
                        <div style="font-weight:600;line-height:1.3">Promosi Iklan Pencarian & Gambar</div>
                        <div class="mt-2" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">Bantu merchant tampil di atas pencarian dan tingkatkan visibilitas dengan Iklan Gambar.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rule"></div>

    @if(isset($beritas) && $beritas->count() > 0)
    <div class="py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <h2 style="font-size:22px;letter-spacing:-.03em;line-height:1.2" class="mb-0">Berita terbaru dari Modul Berita</h2>
            <a href="{{ route('berita.index') }}" class="text-decoration-none" style="font-size:12px;letter-spacing:.06em;text-transform:uppercase;font-weight:700;border-bottom:1.5px solid var(--ink);padding-bottom:2px">Semua berita →</a>
        </div>
        <div class="row g-3">
            @foreach($beritas as $berita)
            <div class="col-md-4">
                <a href="{{ route('berita.show', $berita->slug) }}" class="text-decoration-none h-100 d-block">
                    <article class="card h-100 overflow-hidden">
                        <div style="aspect-ratio:16/10;background:#EDE8E0;overflow:hidden">
                            <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}" style="width:100%;height:100%;object-fit:cover;display:block" onerror="this.style.display='none'">
                        </div>
                        <div class="p-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge-kategori">{{ $berita->kategori }}</span>
                                <span style="font-size:12px;color:var(--muted)">{{ $berita->created_at->format('d M Y') }}</span>
                            </div>
                            <h3 style="font-size:16px;line-height:1.3;letter-spacing:-.02em;font-weight:650" class="mb-0">{{ $berita->judul }}</h3>
                        </div>
                    </article>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    <div class="rule"></div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
        <div style="font-size:13px;color:var(--muted-2)">Update fitur & tips jualan merchant — dirangkum singkat di Modul Berita.</div>
        <a href="{{ route('berita.index') }}" class="text-decoration-none" style="font-size:13px;letter-spacing:.06em;text-transform:uppercase;font-weight:700;border-bottom:1.5px solid var(--ink);padding-bottom:2px">Baca berita terbaru →</a>
    </div>
</div>
@endsection
