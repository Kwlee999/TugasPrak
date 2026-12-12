@extends('layouts.app')
@section('title', 'Profil Perusahaan — Freelance Sales GrabMerchant')
@section('content')
<div class="container" style="max-width:1120px">
    <div class="pt-4 pb-3">
        <div class="label mb-2">Tentang {{ optional($profil)->nama_perusahaan ?? 'Kerjaaku' }}</div>
        <h1 style="font-family:'Newsreader',serif;font-size:clamp(28px,4vw,42px);letter-spacing:-.04em;line-height:1">Freelance paruh waktu<br><span style="font-style:italic">Sales GrabKios / GrabMerchant.</span></h1>
        @if(optional($profil)->logo_url)
            <img src="{{ $profil->logo_url }}" alt="{{ $profil->nama_perusahaan }}" style="max-height:64px;margin-top:16px;object-fit:contain">
        @endif
    </div>
    <div class="rule"></div>

    <div class="row g-4 py-5">
        <div class="col-lg-7">
            @if($profil)
                <p class="mb-3" style="font-size:15.5px;line-height:1.7;color:var(--muted-2)">{{ $profil->deskripsi }}</p>
            @else
                <p class="mb-3" style="font-size:15.5px;line-height:1.7;color:var(--muted-2)">Saya bekerja freelance/paruh waktu sebagai Sales GrabKios / GrabMerchant. Fokus utama membantu toko bergabung menjadi Merchant Grab yang terafiliasi, agar siap jualan online dan meningkatkan visibilitas.</p>
                <p style="font-size:15.5px;line-height:1.7;color:var(--muted-2)" class="mb-0">Tugas harian: edukasi fitur baru di aplikasi GrabMerchant, pendampingan operasional toko, dan mempromosikan Iklan Pencarian serta Iklan Gambar supaya produk merchant lebih mudah ditemukan pembeli.</p>
            @endif
            <div class="rule my-4"></div>
            <div class="row g-3">
                <div class="col-6">
                    <div class="label">Layanan</div>
                    <div style="font-size:14px;line-height:1.6">Akuisisi Merchant<br>Edukasi GrabMerchant<br>Promosi GrabAds</div>
                </div>
                <div class="col-6">
                    <div class="label">Kontak Kerja</div>
                    <div style="font-size:14px;line-height:1.6">
                        {{ optional($profil)->alamat ?? 'GrabMerchant Sales — Freelance' }}<br>
                        @if(optional($profil)->email){{ $profil->email }}<br>@endif
                        @if(optional($profil)->telepon){{ $profil->telepon }}<br>@endif
                        @if(!$profil)
                            Via Modul Berita / WhatsApp
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-4" style="background:var(--ink);color:#FAF8F3;border-color:var(--ink)">
                <div class="label" style="color:rgba(255,255,255,.6)">Komitmen</div>
                <div class="mt-2" style="font-family:'Newsreader',serif;font-size:22px;line-height:1.25">Dampingi toko sampai bisa <span style="font-style:italic;color:#E9E5DD">jalan sendiri di Grab.</span></div>
                <div class="rule my-3" style="background:rgba(255,255,255,.15)"></div>
                <div style="font-size:13px;line-height:1.6;color:rgba(255,255,255,.72)">Bukan cuma daftar. Saya pastikan merchant paham fitur, kelola pesanan lancar, dan tahu cara pakai iklan biar omzet naik.</div>
            </div>
        </div>
    </div>

    @if($profil && ($profil->visi || $profil->misi))
    <div class="row g-3 pb-4">
        @if($profil->visi)
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <div class="label mb-2">Visi</div>
                <div style="font-size:14px;line-height:1.65;color:var(--muted-2)">{{ $profil->visi }}</div>
            </div>
        </div>
        @endif
        @if($profil->misi)
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <div class="label mb-2">Misi</div>
                <div style="font-size:14px;line-height:1.65;color:var(--muted-2)">{{ $profil->misi }}</div>
            </div>
        </div>
        @endif
    </div>
    @endif

    <div class="row g-3 pb-5">
        <div class="col-md-4">
            <div class="card p-4 h-100">
                <div class="label mb-2">Misi 01</div>
                <div style="font-weight:700;letter-spacing:-.02em">Akuisisi yang tuntas</div>
                <div class="mt-2" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">Bantu pendaftaran hingga toko aktif dan terverifikasi sebagai Merchant Grab.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100">
                <div class="label mb-2">Misi 02</div>
                <div style="font-weight:700;letter-spacing:-.02em">Edukasi fitur terbaru</div>
                <div class="mt-2" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">Jelaskan update aplikasi GrabMerchant dengan bahasa sederhana dan praktik langsung.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100">
                <div class="label mb-2">Misi 03</div>
                <div style="font-weight:700;letter-spacing:-.02em">Promosi iklan yang tepat</div>
                <div class="mt-2" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">Edukasi Iklan Pencarian & Iklan Gambar agar budget promosi merchant efektif.</div>
            </div>
        </div>
    </div>
</div>
@endsection
