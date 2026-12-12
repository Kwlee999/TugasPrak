<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Layanan::truncate();
        Schema::enableForeignKeyConstraints();

        $data = [
            [
                'nama' => 'Onboarding Merchant Grab',
                'kategori' => 'Akuisisi',
                'deskripsi' => 'Bantu toko daftar, lengkapi dokumen, dan terafiliasi jadi Merchant Grab sampai siap terima pesanan.',
                'harga' => 'Freelance — Aktif',
                'target' => 'UMKM, warung, resto, toko retail',
                'output' => 'Output: Toko live di GrabMerchant',
                'gambar' => null,
            ],
            [
                'nama' => 'Edukasi Fitur GrabMerchant',
                'kategori' => 'Edukasi',
                'deskripsi' => 'Jelaskan fitur baru di apk GrabMerchant: kelola katalog, atur jam buka, kelola promo & laporan penjualan.',
                'harga' => 'Update Mingguan',
                'target' => 'Dampingi langsung & via Modul Berita',
                'output' => 'Output: Merchant mandiri operasikan toko',
                'gambar' => null,
            ],
            [
                'nama' => 'Promosi Iklan Pencarian & Gambar',
                'kategori' => 'GrabAds',
                'deskripsi' => 'Bantu merchant tampil di posisi atas pencarian dan menarik perhatian lewat Iklan Gambar yang relevan.',
                'harga' => 'Iklan Berbayar',
                'target' => 'Visibilitas naik, pesanan meningkat',
                'output' => 'Output: Iklan aktif & terukur di Grab',
                'gambar' => null,
            ],
        ];

        foreach ($data as $item) {
            Layanan::create($item);
        }
    }
}
