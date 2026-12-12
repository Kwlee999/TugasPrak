<div class="mb-3">
    <label for="judul" class="form-label">Judul *</label>
    <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $berita->judul ?? '') }}" placeholder="Judul artikel berita" required>
    @error('judul')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="kategori" class="form-label">Kategori *</label>
        <input type="text" id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $berita->kategori ?? '') }}" placeholder="Contoh: GrabMerchant" required>
        @error('kategori')<div class="text-error">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="penulis" class="form-label">Penulis *</label>
        <input type="text" id="penulis" name="penulis" class="form-control @error('penulis') is-invalid @enderror" value="{{ old('penulis', $berita->penulis ?? '') }}" placeholder="Nama penulis" required>
        @error('penulis')<div class="text-error">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label for="isi" class="form-label">Isi Berita *</label>
    <textarea id="isi" name="isi" rows="7" class="form-control @error('isi') is-invalid @enderror" placeholder="Tulis isi berita di sini..." required>{{ old('isi', $berita->isi ?? '') }}</textarea>
    @error('isi')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="gambar" class="form-label">Gambar {{ isset($berita) ? '(kosongkan jika tidak diganti)' : '*' }}</label>
    <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp" class="form-control @error('gambar') is-invalid @enderror" {{ isset($berita) ? '' : 'required' }}>
    <div style="font-size:12px;color:var(--muted)" class="mt-1">Format JPG/PNG/WebP, maksimal 2 MB.</div>
    @error('gambar')<div class="text-error">{{ $message }}</div>@enderror
    @if(isset($berita) && $berita->gambar)
        <img src="{{ $berita->gambar_url }}" alt="Gambar saat ini" class="thumb mt-2" style="width:160px;height:100px">
    @endif
</div>
