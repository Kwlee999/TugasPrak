<div class="mb-3">
    <label for="judul" class="form-label">Judul Foto *</label>
    <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $galeri->judul ?? '') }}" placeholder="Judul foto galeri" required>
    @error('judul')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <textarea id="keterangan" name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Keterangan singkat foto...">{{ old('keterangan', $galeri->keterangan ?? '') }}</textarea>
    @error('keterangan')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="tanggal" class="form-label">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', isset($galeri) && $galeri->tanggal ? $galeri->tanggal->format('Y-m-d') : '') }}">
    @error('tanggal')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="gambar" class="form-label">Upload Foto {{ isset($galeri) ? '(kosongkan jika tidak diganti)' : '*' }}</label>
    <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp" class="form-control @error('gambar') is-invalid @enderror" {{ isset($galeri) ? '' : 'required' }}>
    <div style="font-size:12px;color:var(--muted)" class="mt-1">Format JPG/PNG/WebP, maksimal 2 MB.</div>
    @error('gambar')<div class="text-error">{{ $message }}</div>@enderror
    @if(isset($galeri) && $galeri->gambar)<img src="{{ $galeri->gambar_url }}" alt="Foto saat ini" class="thumb mt-2" style="width:160px;height:100px">@endif
</div>
