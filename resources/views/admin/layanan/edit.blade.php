@extends('layouts.admin')
@section('title', 'Ubah Produk / Layanan')
@section('content')
<div class="label mb-2">Produk / Layanan</div>
<h1 style="font-family:'Newsreader',serif;font-size:clamp(24px,3vw,34px);letter-spacing:-.03em;line-height:1" class="mb-0">Ubah Layanan</h1>
<div class="rule my-4"></div>
<div class="card p-4" style="max-width:820px">
    <form method="POST" action="{{ route('admin.layanan.update', $layanan) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.layanan._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Perbarui Layanan</button>
            <a href="{{ route('admin.layanan.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
