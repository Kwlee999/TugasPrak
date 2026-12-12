<footer class="mt-5" style="border-top:1px solid var(--line)">
    <div class="container py-5" style="max-width:1120px">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="brand mb-2">GRABMERCHANT SALES</div>
                <p class="mb-0" style="font-size:13.5px;line-height:1.6;color:var(--muted-2);max-width:36ch">Freelance Sales GrabKios / GrabMerchant — bantu toko terafiliasi jadi Merchant Grab, edukasi fitur baru di apk GrabMerchant, dan promosi Iklan Pencarian & Iklan Gambar.</p>
            </div>
            <div class="col-6 col-lg-3">
                <div class="label mb-3">Navigasi</div>
                <div class="d-flex flex-column gap-2" style="font-size:13.5px">
                    <a class="text-decoration-none" style="color:var(--muted-2)" href="{{ route('beranda') }}">Beranda</a>
                    <a class="text-decoration-none" style="color:var(--muted-2)" href="{{ route('profil') }}">Profil Kerja</a>
                    <a class="text-decoration-none" style="color:var(--muted-2)" href="{{ route('proyek') }}">Layanan</a>
                    <a class="text-decoration-none" style="color:var(--muted-2)" href="{{ route('berita.index') }}">Modul Berita</a>
                    <a class="text-decoration-none" style="color:var(--muted-2)" href="{{ route('galeri') }}">Galeri</a>
                    @if(session()->has('user_id'))
                        <a class="text-decoration-none" style="color:var(--muted-2)" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @else
                        <a class="text-decoration-none" style="color:var(--muted-2)" href="{{ route('login') }}">Login Admin</a>
                    @endif
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="label mb-3">Kontak Kerja</div>
                <div style="font-size:13.5px;line-height:1.7;color:var(--muted-2)">
                    Freelance / Paruh Waktu<br>
                    Sales GrabKios & GrabMerchant
                </div>
            </div>
        </div>
        <div class="rule my-4"></div>
        <div class="d-flex flex-wrap justify-content-between gap-2" style="font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)">
            <span>© 2026 Freelance GrabMerchant</span>
            <span>Modul Berita — Edukasi Merchant & GrabAds</span>
        </div>
    </div>
</footer>
