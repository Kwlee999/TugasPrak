<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProfilPerusahaanController extends Controller
{
    public function index(Request $request)
    {
        $query = ProfilPerusahaan::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $profils = $query->paginate(10)->withQueryString();

        return view('admin.profil-perusahaan.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil-perusahaan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('uploads/profil', 'public_uploads');
        }

        ProfilPerusahaan::create($validated);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function show(ProfilPerusahaan $profil)
    {
        return redirect()->route('admin.profil.edit', $profil);
    }

    public function edit(ProfilPerusahaan $profil)
    {
        return view('admin.profil-perusahaan.edit', ['profil' => $profil]);
    }

    public function update(Request $request, ProfilPerusahaan $profil)
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $this->deleteUploadedFile($profil->logo);
            $validated['logo'] = $request->file('logo')->store('uploads/profil', 'public_uploads');
        }

        $profil->update($validated);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(ProfilPerusahaan $profil)
    {
        $this->deleteUploadedFile($profil->logo);
        $profil->delete();

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil dihapus.');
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
