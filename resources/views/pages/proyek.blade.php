@extends('layouts.app')
@section('title', 'Layanan Merchant — Sales GrabMerchant')
@section('content')
<div class="container" style="max-width:1120px">
    <div class="pt-4 pb-3">
        <div class="label mb-2">Layanan Freelance</div>
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <h1 style="font-family:'Newsreader',serif;font-size:clamp(28px,4vw,42px);letter-spacing:-.04em;line-height:1" class="mb-0">Layanan utama<br><span style="font-style:italic">untuk merchant Grab.</span></h1>
            <div style="font-size:13.5px;color:var(--muted-2);max-width:34ch">Bukan studi kasus fiktif — ini kerja harian freelance Sales GrabKios / GrabMerchant.</div>
        </div>
    </div>
    <div class="rule mb-4"></div>

    @if(isset($layanans) && $layanans->count() > 0)
    <div class="row g-3 g-lg-4">
        @foreach($layanans as $layanan)
        <div class="col-lg-4">
            <div class="card h-100 overflow-hidden">
                @if($layanan->gambar_url)
                <div style="aspect-ratio:16/9;background:#EDE8E0;overflow:hidden">
                    <img src="{{ $layanan->gambar_url }}" alt="{{ $layanan->nama }}" style="width:100%;height:100%;object-fit:cover;display:block" onerror="this.style.display='none'">
                </div>
                @endif
                <div class="p-4" style="padding-top:1.25rem">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="badge-kategori">{{ $layanan->kategori }}</span>
                        @if($layanan->harga)<span class="label" style="font-size:11px">{{ $layanan->harga }}</span>@endif
                    </div>
                    <h2 class="mt-3" style="font-size:19px;letter-spacing:-.03em;line-height:1.2">{{ $layanan->nama }}</h2>
                    <p class="mt-2 mb-0" style="font-size:13.5px;line-height:1.65;color:var(--muted-2)">{{ $layanan->deskripsi }}</p>
                    @if($layanan->target)
                    <div class="rule my-3"></div>
                    <div class="label">Cocok untuk</div>
                    <div style="font-size:13px">{{ $layanan->target }}</div>
                    @endif
                    @if($layanan->output)
                    <div class="mt-3" style="font-size:13px;color:var(--muted)">{{ $layanan->output }}</div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="row g-3 g-lg-4">
        <div class="col-lg-4">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="badge-kategori">Akuisisi</span>
                    <span class="label" style="font-size:11px">Freelance — Aktif</span>
                </div>
                <h2 class="mt-3" style="font-size:19px;letter-spacing:-.03em;line-height:1.2">Onboarding Merchant Grab</h2>
                <p class="mt-2 mb-0" style="font-size:13.5px;line-height:1.65;color:var(--muted-2)">Bantu toko daftar, lengkapi dokumen, dan terafiliasi jadi Merchant Grab sampai siap terima pesanan.</p>
                <div class="rule my-3"></div>
                <div class="label">Cocok untuk</div>
                <div style="font-size:13px">UMKM, warung, resto, toko retail</div>
                <div class="mt-3" style="font-size:13px;color:var(--muted)">Output: Toko live di GrabMerchant</div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="badge-kategori">Edukasi</span>
                    <span class="label" style="font-size:11px">Update Mingguan</span>
                </div>
                <h2 class="mt-3" style="font-size:19px;letter-spacing:-.03em;line-height:1.2">Edukasi Fitur GrabMerchant</h2>
                <p class="mt-2 mb-0" style="font-size:13.5px;line-height:1.65;color:var(--muted-2)">Jelaskan fitur baru di apk GrabMerchant: kelola katalog, atur jam buka, kelola promo & laporan penjualan.</p>
                <div class="rule my-3"></div>
                <div class="label">Metode</div>
                <div style="font-size:13px">Dampingi langsung & via Modul Berita</div>
                <div class="mt-3" style="font-size:13px;color:var(--muted)">Output: Merchant mandiri operasikan toko</div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="badge-kategori">GrabAds</span>
                    <span class="label" style="font-size:11px">Iklan Berbayar</span>
                </div>
                <h2 class="mt-3" style="font-size:19px;letter-spacing:-.03em;line-height:1.2">Promosi Iklan Pencarian & Gambar</h2>
                <p class="mt-2 mb-0" style="font-size:13.5px;line-height:1.65;color:var(--muted-2)">Bantu merchant tampil di posisi atas pencarian dan menarik perhatian lewat Iklan Gambar yang relevan.</p>
                <div class="rule my-3"></div>
                <div class="label">Manfaat</div>
                <div style="font-size:13px">Visibilitas naik, pesanan meningkat</div>
                <div class="mt-3" style="font-size:13px;color:var(--muted)">Output: Iklan aktif & terukur di Grab</div>
            </div>
        </div>
    </div>
    @endif

    <div class="card mt-4 p-3 p-lg-4 d-flex flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div style="font-size:14px;line-height:1.6;color:var(--muted-2)">Punya toko tapi belum di Grab? Atau sudah jadi merchant tapi sepi? Saya bantu dari nol — lihat update fitur di Modul Berita.</div>
        <a href="{{ route('berita.index') }}" class="btn btn-dark flex-shrink-0">Lihat berita merchant</a>
    </div>
</div>
@endsection
