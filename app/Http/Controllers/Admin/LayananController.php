<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $query = Layanan::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $layanans = $query->paginate(10)->withQueryString();

        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'harga' => ['nullable', 'string', 'max:100'],
            'target' => ['nullable', 'string', 'max:255'],
            'output' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('uploads/layanan', 'public_uploads');
        }

        Layanan::create($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Produk/layanan berhasil ditambahkan.');
    }

    public function show(Layanan $layanan)
    {
        return redirect()->route('admin.layanan.edit', $layanan);
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'harga' => ['nullable', 'string', 'max:100'],
            'target' => ['nullable', 'string', 'max:255'],
            'output' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->deleteUploadedFile($layanan->gambar);
            $validated['gambar'] = $request->file('gambar')->store('uploads/layanan', 'public_uploads');
        }

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Produk/layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $this->deleteUploadedFile($layanan->gambar);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Produk/layanan berhasil dihapus.');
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
