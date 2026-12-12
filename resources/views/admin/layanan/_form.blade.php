<div class="mb-3">
    <label for="nama" class="form-label">Nama Produk / Layanan *</label>
    <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $layanan->nama ?? '') }}" placeholder="Nama layanan" required>
    @error('nama')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="kategori" class="form-label">Kategori *</label>
        <input type="text" id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $layanan->kategori ?? '') }}" placeholder="Contoh: Akuisisi" required>
        @error('kategori')<div class="text-error">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="harga" class="form-label">Harga</label>
        <input type="text" id="harga" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $layanan->harga ?? '') }}" placeholder="Contoh: Gratis / Hubungi kami">
        @error('harga')<div class="text-error">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="target" class="form-label">Target / Cocok Untuk</label>
        <input type="text" id="target" name="target" class="form-control @error('target') is-invalid @enderror" value="{{ old('target', $layanan->target ?? '') }}" placeholder="UMKM, warung, toko retail">
        @error('target')<div class="text-error">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi *</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Jelaskan layanan..." required>{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="output" class="form-label">Hasil / Output</label>
    <input type="text" id="output" name="output" class="form-control @error('output') is-invalid @enderror" value="{{ old('output', $layanan->output ?? '') }}" placeholder="Output: Toko live di GrabMerchant">
    @error('output')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="gambar" class="form-label">Gambar Layanan</label>
    <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp" class="form-control @error('gambar') is-invalid @enderror">
    <div style="font-size:12px;color:var(--muted)" class="mt-1">Format JPG/PNG/WebP, maksimal 2 MB. Kosongkan jika tidak diganti.</div>
    @error('gambar')<div class="text-error">{{ $message }}</div>@enderror
    @if(isset($layanan) && $layanan->gambar_url)<img src="{{ $layanan->gambar_url }}" alt="Gambar saat ini" class="thumb mt-2" style="width:160px;height:100px">@endif
</div>
