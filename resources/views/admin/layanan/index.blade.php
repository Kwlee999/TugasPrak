@extends('layouts.admin')
@section('title', 'Kelola Produk / Layanan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-1">
    <div>
        <div class="label mb-2">Pengelolaan Data</div>
        <h1 style="font-family:'Newsreader',serif;font-size:clamp(24px,3vw,34px);letter-spacing:-.03em;line-height:1" class="mb-0">Produk / Layanan</h1>
    </div>
    <a href="{{ route('admin.layanan.create') }}" class="btn btn-dark">+ Tambah Layanan</a>
</div>
<div class="rule my-4"></div>
<form method="GET" action="{{ route('admin.layanan.index') }}" class="d-flex gap-2 mb-3" style="max-width:420px">
    <input type="text" name="search" class="form-control" placeholder="Cari nama atau kategori..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-outline-dark flex-shrink-0">Cari</button>
</form>
<div class="card overflow-hidden">
    <div style="overflow-x:auto">
    <table class="table-admin">
        <thead><tr><th>Gambar</th><th>Nama Layanan</th><th>Kategori</th><th>Harga</th><th>Target</th><th style="text-align:right">Aksi</th></tr></thead>
        <tbody>
        @forelse($layanans as $layanan)
            <tr>
                <td>@if($layanan->gambar_url)<img src="{{ $layanan->gambar_url }}" class="thumb" alt="{{ $layanan->nama }}">@else<span style="color:var(--muted)">—</span>@endif</td>
                <td><div style="font-weight:600">{{ $layanan->nama }}</div><div style="font-size:12px;color:var(--muted)">{{ Str::limit($layanan->deskripsi, 70) }}</div></td>
                <td><span class="badge-kategori">{{ $layanan->kategori }}</span></td>
                <td>{{ $layanan->harga ?? '—' }}</td>
                <td>{{ $layanan->target ?? '—' }}</td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.layanan.edit', $layanan) }}" class="btn btn-dark" style="padding:.35rem .8rem">Ubah</a>
                    <form method="POST" action="{{ route('admin.layanan.destroy', $layanan) }}" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="padding:.35rem .8rem;border-color:#FFCDD2;color:#C62828;background:#fff">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-4">Belum ada data layanan. <a href="{{ route('admin.layanan.create') }}">Tambah layanan</a></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $layanans->links() }}</div>
@endsection
