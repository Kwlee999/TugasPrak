@extends('layouts.app')
@section('title', 'Modul Berita — Freelance GrabMerchant')
@section('content')
<div class="container" style="max-width:1120px">
    <div class="pt-4 pb-3">
        <div>
            <div class="label mb-2">Modul Berita — GrabMerchant</div>
            <h1 style="font-family:'Newsreader',serif;font-size:clamp(28px,4vw,42px);letter-spacing:-.04em;line-height:1" class="mb-2">Update fitur & tips<br><span style="font-style:italic">jualan merchant.</span></h1>
            <div style="font-size:13.5px;color:var(--muted-2)">Edukasi fitur baru GrabMerchant dan promosi Iklan Pencarian & Iklan Gambar — singkat dan bisa dipakai toko.</div>
        </div>
    </div>
    <div class="rule"></div>

    @if(session('success'))
        <div class="mt-3" style="border:1px solid #C8E6C9;background:#F1F8E9;border-radius:10px;padding:.75rem .9rem;font-size:13.5px">{{ session('success') }}</div>
    @endif

    @if($beritas->count() === 0)
        <div class="card mt-4 p-4 text-center" style="border-style:dashed">
            <div style="font-weight:600">Belum ada berita.</div>
            <div style="font-size:13.5px;color:var(--muted-2)">Berita akan tampil di sini saat tersedia.</div>
        </div>
    @else
        <div class="row g-3 g-lg-4 mt-1">
            @foreach($beritas as $item)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('berita.show', $item->slug) }}" class="text-decoration-none h-100 d-block">
                    <article class="card h-100 overflow-hidden">
                        <div style="aspect-ratio: 16/10; background:#EDE8E0; overflow:hidden">
                            <img src="{{ asset('image/' . $item->gambar) }}" alt="{{ $item->judul }}" style="width:100%;height:100%;object-fit:cover;display:block" onerror="this.style.display='none'">
                        </div>
                        <div class="p-3 p-lg-4 d-flex flex-column">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge-kategori">{{ $item->kategori }}</span>
                                <span style="font-size:12px;color:var(--muted)">{{ $item->created_at->format('d M Y') }} · {{ $item->penulis }}</span>
                            </div>
                            <h2 style="font-size:17px;line-height:1.3;letter-spacing:-.02em;font-weight:650" class="mb-2">{{ $item->judul }}</h2>
                            <p class="mb-3" style="font-size:13.5px;line-height:1.6;color:var(--muted-2)">{{ Str::limit(strip_tags($item->isi), 110) }}</p>
                            <span style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:700;border-bottom:1.5px solid var(--ink);padding-bottom:2px;align-self:flex-start">Baca →</span>
                        </div>
                    </article>
                </a>
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $beritas->links() }}
        </div>
    @endif
</div>
@endsection
