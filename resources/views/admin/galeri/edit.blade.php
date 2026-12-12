@extends('layouts.admin')
@section('title', 'Ubah Galeri')
@section('content')
<div class="label mb-2">Galeri</div>
<h1 style="font-family:'Newsreader',serif;font-size:clamp(24px,3vw,34px);letter-spacing:-.03em;line-height:1" class="mb-0">Ubah Galeri</h1>
<div class="rule my-4"></div>
<div class="card p-4" style="max-width:820px">
    <form method="POST" action="{{ route('admin.galeri.update', $galeri) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.galeri._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Perbarui Galeri</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
