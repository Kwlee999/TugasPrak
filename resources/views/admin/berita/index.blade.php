@extends('layouts.admin')
@section('title', 'Kelola Artikel / Berita')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-1">
    <div>
        <div class="label mb-2">Pengelolaan Data</div>
        <h1 style="font-family:'Newsreader',serif;font-size:clamp(24px,3vw,34px);letter-spacing:-.03em;line-height:1" class="mb-0">Artikel / Berita</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.berita.export-pdf') }}" class="btn btn-ghost">Cetak PDF</a>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-dark">+ Tambah Berita</a>
    </div>
</div>
<div class="rule my-4"></div>

<form method="GET" action="{{ route('admin.berita.index') }}" class="d-flex gap-2 mb-3" style="max-width:420px">
    <input type="text" name="search" class="form-control" placeholder="Cari judul, kategori, penulis..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-outline-dark flex-shrink-0">Cari</button>
</form>

<div class="card overflow-hidden">
    <div style="overflow-x:auto">
    <table class="table-admin">
        <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th style="text-align:right">Aksi</th></tr></thead>
        <tbody>
        @forelse($beritas as $berita)
            <tr>
                <td><img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}" class="thumb" onerror="this.style.visibility='hidden'"></td>
                <td><div style="font-weight:600">{{ $berita->judul }}</div><div style="font-size:12px;color:var(--muted)">{{ Str::limit(strip_tags($berita->isi), 70) }}</div></td>
                <td><span class="badge-kategori">{{ $berita->kategori }}</span></td>
                <td>{{ $berita->penulis }}</td>
                <td>{{ $berita->created_at->format('d M Y') }}</td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('berita.show', $berita->slug) }}" target="_blank" class="btn btn-ghost" style="padding:.35rem .8rem">Lihat</a>
                    <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-dark" style="padding:.35rem .8rem">Ubah</a>
                    <form method="POST" action="{{ route('admin.berita.destroy', $berita) }}" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="padding:.35rem .8rem;border-color:#FFCDD2;color:#C62828;background:#fff">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-4">Belum ada data berita. <a href="{{ route('admin.berita.create') }}">Tambah berita</a></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $beritas->links() }}</div>
@endsection
