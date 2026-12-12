<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        ProfilPerusahaan::truncate();
        Schema::enableForeignKeyConstraints();

        ProfilPerusahaan::create([
            'nama_perusahaan' => 'Freelance Sales GrabMerchant',
            'deskripsi' => 'Saya bekerja freelance/paruh waktu sebagai Sales GrabKios / GrabMerchant. Fokus utama membantu toko bergabung menjadi Merchant Grab yang terafiliasi, agar siap jualan online dan meningkatkan visibilitas. Tugas harian: edukasi fitur baru di aplikasi GrabMerchant, pendampingan operasional toko, dan mempromosikan Iklan Pencarian serta Iklan Gambar supaya produk merchant lebih mudah ditemukan pembeli.',
            'visi' => 'Menjadi mitra terpercaya bagi UMKM Indonesia dalam bertumbuh bersama platform GrabMerchant.',
            'misi' => 'Bantu pendaftaran hingga toko aktif dan terverifikasi sebagai Merchant Grab, edukasi fitur terbaru dengan bahasa sederhana, dan promosi iklan yang tepat sasaran.',
            'alamat' => 'Freelance / Paruh Waktu — Sales GrabKios & GrabMerchant',
            'email' => 'admin@example.com',
            'telepon' => '081234567890',
            'logo' => null,
        ]);
    }
}
