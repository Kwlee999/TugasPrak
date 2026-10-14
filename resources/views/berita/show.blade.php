@extends('layouts.app')
@section('title', $berita->judul . ' — Modul Berita GrabMerchant')
@section('content')
<div class="container" style="max-width:760px">
    <div class="pt-4">
        <a href="{{ route('berita.index') }}" class="text-decoration-none" style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:700;color:var(--muted-2)">← Kembali ke Berita</a>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
            <span class="badge-kategori">{{ $berita->kategori }}</span>
            <span style="font-size:13px;color:var(--muted)">{{ $berita->created_at->format('d M Y') }} · {{ $berita->penulis }}</span>
        </div>
        <h1 class="mt-3" style="font-family:'Newsreader',serif;font-size:clamp(28px,4.2vw,40px);line-height:1.05;letter-spacing:-.04em;font-weight:400">{{ $berita->judul }}</h1>
        <div class="rule my-4"></div>
    </div>

    <div style="border:1px solid var(--line);border-radius:14px;overflow:hidden;background:#fff">
        <img id="berita-img" src="{{ asset('image/' . $berita->gambar) }}" alt="{{ $berita->judul }}" title="Klik untuk memperbesar" style="width:100%;height:auto;display:block;aspect-ratio:16/9;object-fit:cover;background:#EDE8E0;cursor:zoom-in" onerror="this.style.display='none'">
        <div style="text-align:center;font-size:11px;letter-spacing:.06em;color:var(--muted);padding:6px 0 8px">Klik foto untuk memperbesar & adjust</div>
    </div>
    <div id="imgLightbox" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,15,15,.92);align-items:center;justify-content:center;padding:24px">
        <button onclick="closeLb()" style="position:absolute;top:16px;right:16px;background:#fff;border:none;border-radius:999px;width:36px;height:36px;font-size:18px;cursor:pointer;line-height:1">×</button>
        <div style="position:absolute;top:16px;left:50%;transform:translateX(-50%);display:flex;gap:8px">
            <button onclick="zoomLb(0.2)" style="background:#fff;border:1px solid #ddd;border-radius:999px;padding:6px 14px;font-weight:700;cursor:pointer">+</button>
            <button onclick="zoomLb(-0.2)" style="background:#fff;border:1px solid #ddd;border-radius:999px;padding:6px 14px;font-weight:700;cursor:pointer">−</button>
            <button onclick="resetLb()" style="background:#fff;border:1px solid #ddd;border-radius:999px;padding:6px 14px;font-size:12px;font-weight:700;cursor:pointer">Reset</button>
        </div>
        <img id="lbImg" src="{{ asset('image/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="max-width:min(92vw,1100px);max-height:86vh;object-fit:contain;transition:transform .15s;cursor:grab;user-select:none">
        <div style="position:absolute;bottom:16px;left:50%;transform:translateX(-50%);color:#aaa;font-size:11px;letter-spacing:.06em;text-align:center">Scroll untuk zoom · drag untuk geser · klik area gelap / Esc untuk tutup</div>
    </div>
    <script>
        (function() {
            const img = document.getElementById('berita-img'),
                lb = document.getElementById('imgLightbox'),
                lbImg = document.getElementById('lbImg');
            let scale = 1,
                tx = 0,
                ty = 0,
                dragging = false,
                sx = 0,
                sy = 0;

            function apply() {
                lbImg.style.transform = `translate(${tx}px,${ty}px) scale(${scale})`;
            }
            window.zoomLb = d => {
                scale = Math.min(4, Math.max(0.5, scale + d));
                apply();
            };
            window.resetLb = () => {
                scale = 1;
                tx = 0;
                ty = 0;
                apply();
            };
            window.closeLb = () => {
                lb.style.display = 'none';
                document.body.style.overflow = '';
                resetLb();
            };

            function openLb() {
                lb.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
            img.addEventListener('click', openLb);
            lb.addEventListener('click', e => {
                if (e.target === lb) closeLb();
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && lb.style.display === 'flex') closeLb();
            });
            lb.addEventListener('wheel', e => {
                e.preventDefault();
                zoomLb(e.deltaY < 0 ? 0.15 : -0.15);
            }, {
                passive: false
            });
            lbImg.addEventListener('mousedown', e => {
                dragging = true;
                sx = e.clientX - tx;
                sy = e.clientY - ty;
                lbImg.style.cursor = 'grabbing';
            });
            window.addEventListener('mousemove', e => {
                if (!dragging) return;
                tx = e.clientX - sx;
                ty = e.clientY - sy;
                apply();
            });
            window.addEventListener('mouseup', () => {
                dragging = false;
                lbImg.style.cursor = 'grab';
            });
            lbImg.addEventListener('touchstart', e => {
                dragging = true;
                sx = e.touches[0].clientX - tx;
                sy = e.touches[0].clientY - ty;
            }, {
                passive: true
            });
            window.addEventListener('touchmove', e => {
                if (!dragging) return;
                tx = e.touches[0].clientX - sx;
                ty = e.touches[0].clientY - sy;
                apply();
            }, {
                passive: true
            });
            window.addEventListener('touchend', () => dragging = false);
            lbImg.addEventListener('dblclick', resetLb);
        })();
    </script>

    <article class="prose mt-4" style="font-size:16.5px">
        <p style="white-space:pre-wrap">{{ $berita->isi }}</p>
    </article>

    <div class="rule my-5"></div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('berita.index') }}" class="btn btn-ghost">← Daftar berita</a>
    </div>
</div>
@endsection