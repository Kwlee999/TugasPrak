<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        $beritas = $query->paginate(10)->withQueryString();

        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kategori' => ['required', 'string', 'max:100'],
            'penulis' => ['required', 'string', 'max:100'],
        ]);

        $gambar = $request->file('gambar')->store('uploads/berita', 'public_uploads');

        Berita::create([
            'judul' => $validated['judul'],
            'slug' => $this->uniqueSlug($validated['judul']),
            'isi' => $validated['isi'],
            'gambar' => $gambar,
            'kategori' => $validated['kategori'],
            'penulis' => $validated['penulis'],
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Artikel berita berhasil ditambahkan.');
    }

    public function show(Berita $berita)
    {
        return redirect()->route('admin.berita.edit', $berita);
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kategori' => ['required', 'string', 'max:100'],
            'penulis' => ['required', 'string', 'max:100'],
        ]);

        $data = [
            'judul' => $validated['judul'],
            'slug' => $this->uniqueSlug($validated['judul'], $berita->id),
            'isi' => $validated['isi'],
            'kategori' => $validated['kategori'],
            'penulis' => $validated['penulis'],
        ];

        if ($request->hasFile('gambar')) {
            $this->deleteUploadedFile($berita->gambar);
            $data['gambar'] = $request->file('gambar')->store('uploads/berita', 'public_uploads');
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Artikel berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $this->deleteUploadedFile($berita->gambar);
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Artikel berita berhasil dihapus.');
    }

    public function exportPdf()
    {
        $beritas = Berita::latest()->get();
        $pdf = Pdf::loadView('admin.report.berita-pdf', compact('beritas'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-berita.pdf');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $base = $slug;
        $counter = 1;

        while (Berita::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $counter++;
            $slug = $base.'-'.$counter;
        }

        return $slug;
    }

    private function deleteUploadedFile(?string $path): void
    {
        if ($path && str_contains($path, '/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
