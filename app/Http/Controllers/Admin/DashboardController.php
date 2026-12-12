<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalBerita' => Berita::count(),
            'totalProfil' => ProfilPerusahaan::count(),
            'totalLayanan' => Layanan::count(),
            'totalGaleri' => Galeri::count(),
            'beritaTerbaru' => Berita::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', $data);
    }
}
