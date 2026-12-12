<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public_uploads');

        $this->admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
        ]);
    }

    private function loginAsAdmin(): void
    {
        $this->withSession([
            'user_id' => $this->admin->id,
            'user_name' => $this->admin->name,
            'user_email' => $this->admin->email,
        ]);
    }

    public function test_admin_page_redirects_to_login_when_not_authenticated(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_manual_login_with_wrong_password_fails_and_correct_password_opens_dashboard(): void
    {
        $this->post(route('login.process'), [
            'email' => 'admin@example.com',
            'password' => 'password-salah',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.process'), [
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('user_id', $this->admin->id);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Ringkasan');
    }

    public function test_logout_clears_session(): void
    {
        $this->loginAsAdmin();

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertFalse(session()->has('user_id'));
    }

    public function test_admin_can_crud_berita_with_upload_and_validation(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.berita.store'), [
            'judul' => '',
        ])->assertSessionHasErrors(['judul', 'isi', 'gambar', 'kategori', 'penulis']);

        $this->post(route('admin.berita.store'), [
            'judul' => 'Berita Uji Coba Admin',
            'isi' => 'Isi berita uji coba dari halaman administrator.',
            'gambar' => UploadedFile::fake()->image('berita-uji.jpg'),
            'kategori' => 'GrabMerchant',
            'penulis' => 'Administrator',
        ], ['Accept' => 'text/html'])->assertRedirect(route('admin.berita.index'));

        $berita = Berita::where('slug', 'berita-uji-coba-admin')->firstOrFail();
        $this->assertNotEmpty($berita->gambar);
        $this->get(route('admin.berita.index'))->assertOk()->assertSee('Berita Uji Coba Admin');

        $this->put(route('admin.berita.update', $berita), [
            'judul' => 'Berita Uji Coba yang Diubah',
            'isi' => 'Isi yang sudah diperbarui.',
            'kategori' => 'GrabAds',
            'penulis' => 'Administrator',
        ])->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('beritas', ['judul' => 'Berita Uji Coba yang Diubah', 'kategori' => 'GrabAds']);

        $this->delete(route('admin.berita.destroy', $berita->fresh()))
            ->assertRedirect(route('admin.berita.index'));
        $this->assertDatabaseMissing('beritas', ['judul' => 'Berita Uji Coba yang Diubah']);
    }

    public function test_admin_can_crud_profil_layanan_dan_galeri(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.profil.store'), [
            'nama_perusahaan' => 'Perusahaan Uji',
            'deskripsi' => 'Deskripsi perusahaan uji.',
            'email' => 'bukan-email',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.profil.store'), [
            'nama_perusahaan' => 'Perusahaan Uji',
            'deskripsi' => 'Deskripsi perusahaan uji.',
            'visi' => 'Visi uji',
            'misi' => 'Misi uji',
            'alamat' => 'Jl. Uji No. 1',
            'email' => 'uji@example.com',
            'telepon' => '081234567890',
            'logo' => UploadedFile::fake()->image('logo.jpg'),
        ])->assertRedirect(route('admin.profil.index'));

        $profil = ProfilPerusahaan::where('nama_perusahaan', 'Perusahaan Uji')->firstOrFail();
        $this->get(route('profil'))->assertOk()->assertSee('Perusahaan Uji');

        $this->put(route('admin.profil.update', $profil), [
            'nama_perusahaan' => 'Perusahaan Uji Diubah',
            'deskripsi' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('admin.profil.index'));
        $this->assertDatabaseHas('profil_perusahaans', ['nama_perusahaan' => 'Perusahaan Uji Diubah']);

        $this->delete(route('admin.profil.destroy', $profil))->assertRedirect(route('admin.profil.index'));
        $this->assertDatabaseCount('profil_perusahaans', 0);

        $this->post(route('admin.layanan.store'), [
            'nama' => 'Layanan Uji',
            'kategori' => 'Edukasi',
            'deskripsi' => 'Deskripsi layanan uji.',
            'gambar' => UploadedFile::fake()->image('layanan.jpg'),
        ])->assertRedirect(route('admin.layanan.index'));

        $this->get(route('proyek'))->assertOk()->assertSee('Layanan Uji');
        $layanan = Layanan::where('nama', 'Layanan Uji')->firstOrFail();
        $this->delete(route('admin.layanan.destroy', $layanan))->assertRedirect(route('admin.layanan.index'));
        $this->assertDatabaseMissing('layanans', ['nama' => 'Layanan Uji']);

        $this->post(route('admin.galeri.store'), [
            'judul' => 'Galeri Uji',
            'keterangan' => 'Foto uji.',
            'gambar' => UploadedFile::fake()->image('galeri.jpg'),
            'tanggal' => '2026-12-12',
        ])->assertRedirect(route('admin.galeri.index'));

        $this->get(route('galeri'))->assertOk()->assertSee('Galeri Uji');
        $galeri = Galeri::where('judul', 'Galeri Uji')->firstOrFail();
        $this->delete(route('admin.galeri.destroy', $galeri))->assertRedirect(route('admin.galeri.index'));
        $this->assertDatabaseMissing('galeris', ['judul' => 'Galeri Uji']);
    }

    public function test_admin_can_export_berita_report_to_pdf(): void
    {
        $this->loginAsAdmin();

        Berita::create([
            'judul' => 'Berita Laporan PDF',
            'slug' => 'berita-laporan-pdf',
            'isi' => 'Isi laporan.',
            'gambar' => 'berita1.jpg',
            'kategori' => 'GrabMerchant',
            'penulis' => 'Administrator',
        ]);

        $response = $this->get(route('admin.berita.export-pdf'));

        $response->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('laporan-berita.pdf', $response->headers->get('content-disposition'));
    }

    public function test_dashboard_shows_summary_counts(): void
    {
        $this->loginAsAdmin();

        Berita::create([
            'judul' => 'Berita Dashboard',
            'slug' => 'berita-dashboard',
            'isi' => 'Isi.',
            'gambar' => 'berita1.jpg',
            'kategori' => 'GrabMerchant',
            'penulis' => 'Administrator',
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Berita Dashboard')
            ->assertSee('Artikel / Berita');
    }
}
