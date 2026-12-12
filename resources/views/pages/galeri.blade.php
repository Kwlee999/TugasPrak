@extends('layouts.app')
@section('title', 'Galeri — Freelance Sales GrabMerchant')
@section('content')
<div class="container" style="max-width:1120px">
    <div class="pt-4 pb-3">
        <div class="label mb-2">Galeri Kegiatan</div>
        <h1 style="font-family:'Newsreader',serif;font-size:clamp(28px,4vw,42px);letter-spacing:-.04em;line-height:1" class="mb-2">Dokumentasi <span style="font-style:italic">kerja merchant.</span></h1>
        <div style="font-size:13.5px;color:var(--muted-2)">Foto kegiatan onboarding, edukasi fitur, dan pendampingan merchant GrabMerchant.</div>
    </div>
    <div class="rule"></div>

    @if($galeris->count() === 0)
        <div class="card mt-4 p-4 text-center" style="border-style:dashed">
            <div style="font-weight:600">Belum ada galeri.</div>
            <div style="font-size:13.5px;color:var(--muted-2)">Foto galeri akan tampil di sini saat tersedia.</div>
        </div>
    @else
        <div class="row g-3 g-lg-4 mt-1">
            @foreach($galeris as $galeri)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 overflow-hidden">
                    <div style="aspect-ratio:16/10;background:#EDE8E0;overflow:hidden">
                        <img src="{{ $galeri->gambar_url }}" alt="{{ $galeri->judul }}" style="width:100%;height:100%;object-fit:cover;display:block" onerror="this.style.display='none'">
                    </div>
                    <div class="p-3 p-lg-4">
                        <div style="font-size:12px;color:var(--muted)" class="mb-1">{{ $galeri->tanggal ? $galeri->tanggal->format('d M Y') : '' }}</div>
                        <h2 style="font-size:17px;line-height:1.3;letter-spacing:-.02em;font-weight:650" class="mb-2">{{ $galeri->judul }}</h2>
                        <p class="mb-0" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">{{ $galeri->keterangan }}</p>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">{{ $galeris->links() }}</div>
    @endif
</div>
@endsection
