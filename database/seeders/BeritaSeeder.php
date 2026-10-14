<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Berita::truncate();
        Schema::enableForeignKeyConstraints();

        $data = [
            [
                'judul' => 'Iklan Gambar: Tarik Perhatian Pembeli dengan Visual',
                'isi' => 'Iklan Gambar menampilkan banner toko di halaman strategis GrabFood/GrabMart. Visual menarik = klik lebih tinggi. Tugas saya edukasi merchant memilih gambar yang jelas, promo relevan, dan waktu tayang terbaik untuk meningkatkan visibilitas dan pesanan.',
                'gambar' => 'berita1.jpg',
                'kategori' => 'GrabMerchant',
                'penulis' => 'Sales GrabMerchant',
            ],
            [
                'judul' => 'Iklan Pencarian Grab: Bikin Toko Muncul di Atas',
                'isi' => 'Iklan Pencarian (Search Ads) membantu toko tampil di posisi teratas saat pembeli cari produk. Cocok untuk merchant baru yang ingin cepat dikenal. Saya bantu setting budget harian, pilih produk unggulan, dan pantau performa iklan biar promosi tepat sasaran.',
                'gambar' => 'berita2.jpg',
                'kategori' => 'GrabAds',
                'penulis' => 'Sales GrabMerchant',
            ],
            [
                'judul' => 'Fitur Baru GrabMerchant: Kelola Pesanan Lebih Cepat',
                'isi' => 'Update terbaru aplikasi GrabMerchant memudahkan merchant mengatur jam operasional, kelola katalog menu, dan pantau laporan penjualan harian langsung dari HP. Sebagai Sales GrabMerchant, saya bantu edukasi cara pakai fitur ini agar toko tidak ketinggalan dan operasional lebih rapi.',
                'gambar' => 'berita3.jpg',
                'kategori' => 'GrabAds',
                'penulis' => 'Sales GrabMerchant',
            ],
        ];

        foreach ($data as $item) {
            Berita::create([
                'judul' => $item['judul'],
                'slug' => Str::slug($item['judul']),
                'isi' => $item['isi'],
                'gambar' => $item['gambar'],
                'kategori' => $item['kategori'],
                'penulis' => $item['penulis'],
            ]);
        }
    }
}
