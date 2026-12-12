<div class="mb-3">
    <label for="nama_perusahaan" class="form-label">Nama Perusahaan *</label>
    <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror" value="{{ old('nama_perusahaan', $profil->nama_perusahaan ?? '') }}" placeholder="Nama perusahaan / usaha" required>
    @error('nama_perusahaan')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi *</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Tentang perusahaan..." required>{{ old('deskripsi', $profil->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="visi" class="form-label">Visi</label>
        <textarea id="visi" name="visi" rows="3" class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi ?? '') }}</textarea>
        @error('visi')<div class="text-error">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="misi" class="form-label">Misi</label>
        <textarea id="misi" name="misi" rows="3" class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $profil->misi ?? '') }}</textarea>
        @error('misi')<div class="text-error">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <input type="text" id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $profil->alamat ?? '') }}">
    @error('alamat')<div class="text-error">{{ $message }}</div>@enderror
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profil->email ?? '') }}">
        @error('email')<div class="text-error">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="telepon" class="form-label">Telepon / WhatsApp</label>
        <input type="text" id="telepon" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $profil->telepon ?? '') }}">
        @error('telepon')<div class="text-error">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label for="logo" class="form-label">Logo Perusahaan</label>
    <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp" class="form-control @error('logo') is-invalid @enderror">
    <div style="font-size:12px;color:var(--muted)" class="mt-1">Format JPG/PNG/WebP, maksimal 2 MB.</div>
    @error('logo')<div class="text-error">{{ $message }}</div>@enderror
    @if(isset($profil) && $profil->logo_url)<img src="{{ $profil->logo_url }}" alt="Logo saat ini" class="thumb mt-2" style="width:120px;height:80px;object-fit:contain">@endif
</div>
