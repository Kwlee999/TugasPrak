<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel Berita</title>
    <style>
        body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}
        h1{font-size:18px;margin:0 0 4px}
        .sub{font-size:11px;color:#666;margin-bottom:16px}
        table{width:100%;border-collapse:collapse}
        th{background:#131313;color:#fff;text-align:left;padding:8px;font-size:10px;text-transform:uppercase;letter-spacing:.05em}
        td{padding:7px 8px;border-bottom:1px solid #ddd;vertical-align:top}
        .judul{font-weight:bold}
        .meta{color:#888;font-size:10px}
    </style>
</head>
<body>
    <h1>Laporan Artikel / Berita</h1>
    <div class="sub">Freelance Sales GrabKios / GrabMerchant &mdash; Dicetak pada {{ now()->format('d M Y H:i') }} &mdash; Total: {{ $beritas->count() }} artikel</div>
    <table>
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:34%">Judul</th>
                <th style="width:14%">Kategori</th>
                <th style="width:16%">Penulis</th>
                <th style="width:14%">Tanggal</th>
                <th style="width:18%">Slug</th>
            </tr>
        </thead>
        <tbody>
            @forelse($beritas as $berita)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><span class="judul">{{ $berita->judul }}</span><br><span class="meta">{{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 120) }}</span></td>
                <td>{{ $berita->kategori }}</td>
                <td>{{ $berita->penulis }}</td>
                <td>{{ $berita->created_at->format('d M Y') }}</td>
                <td>{{ $berita->slug }}</td>
            </tr>
            @empty
            <tr><td colspan="6">Belum ada data berita.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
