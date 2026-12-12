@extends('layouts.admin')
@section('title', 'Tambah Artikel / Berita')
@section('content')
<div class="label mb-2">Artikel / Berita</div>
<h1 style="font-family:'Newsreader',serif;font-size:clamp(24px,3vw,34px);letter-spacing:-.03em;line-height:1" class="mb-0">Tambah Berita</h1>
<div class="rule my-4"></div>
<div class="card p-4" style="max-width:820px">
    <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.berita._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Simpan Berita</button>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
