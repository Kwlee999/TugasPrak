@extends('layouts.admin')
@section('title', 'Kelola Profil Perusahaan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-1">
    <div>
        <div class="label mb-2">Pengelolaan Data</div>
        <h1 style="font-family:'Newsreader',serif;font-size:clamp(24px,3vw,34px);letter-spacing:-.03em;line-height:1" class="mb-0">Profil Perusahaan</h1>
    </div>
    <a href="{{ route('admin.profil.create') }}" class="btn btn-dark">+ Tambah Profil</a>
</div>
<div class="rule my-4"></div>
<form method="GET" action="{{ route('admin.profil.index') }}" class="d-flex gap-2 mb-3" style="max-width:420px">
    <input type="text" name="search" class="form-control" placeholder="Cari nama, email, alamat..." value="{{ request('search') }}">
    <button type="submit" class="btn btn-outline-dark flex-shrink-0">Cari</button>
</form>
<div class="card overflow-hidden">
    <div style="overflow-x:auto">
    <table class="table-admin">
        <thead><tr><th>Logo</th><th>Nama Perusahaan</th><th>Email</th><th>Telepon</th><th>Alamat</th><th style="text-align:right">Aksi</th></tr></thead>
        <tbody>
        @forelse($profils as $item)
            <tr>
                <td>@if($item->logo_url)<img src="{{ $item->logo_url }}" class="thumb" alt="Logo">@else<span style="color:var(--muted)">—</span>@endif</td>
                <td><div style="font-weight:600">{{ $item->nama_perusahaan }}</div><div style="font-size:12px;color:var(--muted)">{{ Str::limit($item->deskripsi, 70) }}</div></td>
                <td>{{ $item->email ?? '—' }}</td>
                <td>{{ $item->telepon ?? '—' }}</td>
                <td>{{ $item->alamat ?? '—' }}</td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('profil') }}" target="_blank" class="btn btn-ghost" style="padding:.35rem .8rem">Lihat</a>
                    <a href="{{ route('admin.profil.edit', $item) }}" class="btn btn-dark" style="padding:.35rem .8rem">Ubah</a>
                    <form method="POST" action="{{ route('admin.profil.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus profil perusahaan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="padding:.35rem .8rem;border-color:#FFCDD2;color:#C62828;background:#fff">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-4">Belum ada data profil. <a href="{{ route('admin.profil.create') }}">Tambah profil</a></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-3">{{ $profils->links() }}</div>
@endsection
