@extends('layouts.admin')
@section('title', 'Kelola Galeri')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-1">
    <div>
        <div class="label mb-2">Pengelolaan Data</div>
        <h1 style="font-family:'Newsreader',serif;font-size:clamp(24px,3vw,34px);letter-spacing:-.03em;line-height:1" class="mb-0">Galeri</h1>
    </div>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-dark">+ Tambah Galeri</a>
</div>
<div class="rule my-4"></div>
<form method="GET" action="{{ route('admin.galeri.index') }}" class="d-flex gap-2 mb-3" style="max-width:420px">
    <input type="text" name="search" class="form-control" placeholder="Cari judul galeri..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-outline-dark flex-shrink-0">Cari</button>
</form>
<div class="card overflow-hidden">
    <div style="overflow-x:auto">
    <table class="table-admin">
        <thead><tr><th>Gambar</th><th>Judul</th><th>Keterangan</th><th>Tanggal</th><th style="text-align:right">Aksi</th></tr></thead>
        <tbody>
        @forelse($galeris as $galeri)
            <tr>
                <td><img src="{{ $galeri->gambar_url }}" class="thumb" alt="{{ $galeri->judul }}"></td>
                <td style="font-weight:600">{{ $galeri->judul }}</td>
                <td>{{ Str::limit($galeri->keterangan ?? '—', 70) }}</td>
                <td>{{ $galeri->tanggal ? $galeri->tanggal->format('d M Y') : '—' }}</td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-dark" style="padding:.35rem .8rem">Ubah</a>
                    <form method="POST" action="{{ route('admin.galeri.destroy', $galeri) }}" class="d-inline" onsubmit="return confirm('Hapus galeri ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="padding:.35rem .8rem;border-color:#FFCDD2;color:#C62828;background:#fff">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4">Belum ada data galeri. <a href="{{ route('admin.galeri.create') }}">Tambah galeri</a></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $galeris->links() }}</div>
@endsection
