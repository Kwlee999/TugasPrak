<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Galeri::truncate();
        Schema::enableForeignKeyConstraints();

        $data = [
            [
                'judul' => 'Pendampingan Onboarding Merchant',
                'keterangan' => 'Bantu toko retail mendaftar dan terverifikasi menjadi Merchant Grab.',
                'gambar' => 'uploads/galeri/pendampingan-merchant-1.jpg',
                'tanggal' => '2026-10-01',
            ],
            [
                'judul' => 'Edukasi Iklan Pencarian GrabAds',
                'keterangan' => 'Sosialisasi Iklan Pencarian agar toko muncul di posisi atas hasil pencarian.',
                'gambar' => 'uploads/galeri/pendampingan-merchant-2.jpg',
                'tanggal' => '2026-10-08',
            ],
            [
                'judul' => 'Update Fitur GrabMerchant',
                'keterangan' => 'Edukasi fitur terbaru aplikasi GrabMerchant untuk kelola pesanan lebih cepat.',
                'gambar' => 'uploads/galeri/edukasi-grabmerchant.jpg',
                'tanggal' => '2026-10-14',
            ],
        ];

        foreach ($data as $item) {
            Galeri::create($item);
        }
    }
}
