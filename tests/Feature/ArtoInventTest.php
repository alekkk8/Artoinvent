<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\DesainKustom;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\TemplatDesain;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ArtoInventTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_katalog_publik_menampilkan_produk_dan_status_tanpa_jumlah_stok_internal(): void
    {
        $response = $this->get('/katalog');

        $response->assertStatus(200);
        $response->assertSee('Meja makan Sena');
        $response->assertSee('Tersedia');
        $response->assertSee('Tidak Tersedia');
        $response->assertDontSee('8 unit');
        $response->assertDontSee('12 unit');
    }

    public function test_katalog_dapat_difilter_berdasarkan_kategori_dan_pencarian(): void
    {
        $response = $this->get('/katalog?kategori=kursi');
        $response->assertStatus(200);
        $response->assertSee('Kursi santai Ranu');
        $response->assertDontSee('Meja makan Sena');

        $searchResponse = $this->get('/katalog?q=Nara');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Rak buku Nara');
        $searchResponse->assertDontSee('Kursi santai Ranu');
    }

    public function test_detail_produk_menampilkan_informasi_dan_tautan_whatsapp(): void
    {
        $produk = Produk::where('nama_produk', 'Meja makan Sena')->firstOrFail();

        $response = $this->get('/katalog/'.$produk->id_produk);
        $response->assertStatus(200);
        $response->assertSee('Meja makan Sena');
        $response->assertSee('Rp2.450.000');
        $response->assertSee('https://wa.me/6281329743621', false);
    }

    public function test_pelanggan_dapat_memilih_templat_mengakses_editor_dan_menyimpan_desain(): void
    {
        $this->get('/desain/templat')->assertStatus(200)->assertSee('Meja makan');

        $templat = TemplatDesain::where('nama_templat', 'Meja makan')->firstOrFail();
        $this->get('/desain/editor/'.$templat->id_templat)->assertStatus(200)->assertSee('Sesuaikan furnitur');

        $payload = json_encode([
            'bentuk' => 'meja_makan',
            'ukuran' => ['panjang' => 180, 'lebar' => 90, 'tinggi' => 75],
            'warna' => 'walnut',
            'komponen' => ['kaki_lurus', 'rak_bawah'],
        ]);

        $response = $this->post('/desain/simpan', [
            'id_templat' => $templat->id_templat,
            'nama_rancangan' => 'Meja Ruang Makan Keluarga',
            'konfigurasi_desain' => $payload,
        ]);

        $desain = DesainKustom::firstOrFail();
        $this->assertTrue(Str::isUuid($desain->token_tautan));
        $response->assertRedirect('/desain/'.$desain->token_tautan);

        $this->get('/desain/'.$desain->token_tautan)
            ->assertStatus(200)
            ->assertSee('Meja Ruang Makan Keluarga')
            ->assertSee('180 / 90 / 75 cm')
            ->assertSee('Jati Tua');
    }

    public function test_simpan_desain_menolak_ukuran_di_luar_batas_templat(): void
    {
        $templat = TemplatDesain::where('nama_templat', 'Meja makan')->firstOrFail();

        $payload = json_encode([
            'ukuran' => ['panjang' => 999, 'lebar' => 80, 'tinggi' => 75],
            'warna' => 'natural',
            'komponen' => ['kaki_lurus'],
        ]);

        $response = $this->post('/desain/simpan', [
            'id_templat' => $templat->id_templat,
            'nama_rancangan' => 'Meja Invalid',
            'konfigurasi_desain' => $payload,
        ]);

        $response->assertSessionHasErrors('konfigurasi_desain');
        $this->assertDatabaseCount('desain_kustom', 0);
    }

    public function test_halaman_admin_dilindungi_autentikasi(): void
    {
        $this->get('/admin/produk')->assertRedirect('/admin/login');
        $this->get('/admin/stok')->assertRedirect('/admin/login');
    }

    public function test_admin_dapat_login_kelola_produk_stok_dan_foto(): void
    {
        $admin = Admin::where('username', 'admin')->firstOrFail();

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'salah1234',
        ])->assertSessionHasErrors('username');

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'admin1234',
        ])->assertRedirect('/admin/produk');

        $this->assertAuthenticatedAs($admin, 'admin');

        Storage::fake('public');
        $kategori = Kategori::where('slug', 'meja')->firstOrFail();

        $this->post('/admin/produk', [
            'nama_produk' => 'Meja Konsol Jati',
            'id_kategori' => $kategori->id_kategori,
            'harga' => 1750000,
            'stok' => 4,
            'deskripsi' => 'Meja konsol untuk lorong rumah.',
            'foto' => UploadedFile::fake()->image('konsol.jpg'),
        ])->assertRedirect('/admin/produk');

        $produk = Produk::where('nama_produk', 'Meja Konsol Jati')->firstOrFail();
        $this->assertEquals(4, $produk->stok);
        Storage::disk('public')->assertExists($produk->foto_path);

        // Update stok ke 0 -> status otomatis Tidak Tersedia
        $this->put('/admin/stok/'.$produk->id_produk, ['stok' => 0])
            ->assertRedirect('/admin/stok/'.$produk->id_produk.'/edit');
        $this->assertEquals('Tidak Tersedia', $produk->fresh()->getStatusKetersediaan());

        // Tolak stok negatif
        $this->put('/admin/stok/'.$produk->id_produk, ['stok' => -5])
            ->assertSessionHasErrors('stok');

        // Hapus produk
        $this->delete('/admin/produk/'.$produk->id_produk)
            ->assertRedirect('/admin/produk');
        $this->assertDatabaseMissing('produk', ['id_produk' => $produk->id_produk]);
    }

    public function test_footer_tampil_di_halaman_pengguna_dan_tidak_di_halaman_admin(): void
    {
        $this->get('/katalog')
            ->assertStatus(200)
            ->assertSee('Kontak &amp; Lokasi Toko', false)
            ->assertSee('Janggan Rejo RT.03/RW.02, Mlese, Cawas, Klaten, Jawa Tengah');

        $this->get('/desain/templat')
            ->assertStatus(200)
            ->assertSee('Konsultasi via WhatsApp');

        $templat = TemplatDesain::firstOrFail();
        $this->get('/desain/editor/'.$templat->id_templat)
            ->assertStatus(200)
            ->assertSee('Kontak &amp; Lokasi Toko', false);

        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertDontSee('Kontak &amp; Lokasi Toko', false);

        $admin = Admin::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin, 'admin')
            ->get('/admin/produk')
            ->assertStatus(200)
            ->assertDontSee('Kontak &amp; Lokasi Toko', false);
    }

    public function test_admin_dapat_mengubah_username_dan_password_login(): void
    {
        $this->get('/admin/akun')->assertRedirect('/admin/login');

        $admin = Admin::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin, 'admin');

        $this->get('/admin/akun')->assertStatus(200)->assertSee('Akun admin');

        // Tolak jika password konfirmasi salah
        $this->put('/admin/akun/username', [
            'username' => 'adminbaru1',
            'password_konfirmasi' => 'salah1234',
        ])->assertSessionHasErrors('password_konfirmasi');

        // Ubah username dengan benar
        $this->put('/admin/akun/username', [
            'username' => 'adminbaru1',
            'password_konfirmasi' => 'admin1234',
        ])->assertRedirect('/admin/akun');

        $this->assertEquals('adminbaru1', $admin->fresh()->username);

        // Ubah password dengan benar
        $this->put('/admin/akun/password', [
            'password_saat_ini' => 'admin1234',
            'password_baru' => 'rahasia99',
            'password_baru_confirmation' => 'rahasia99',
        ])->assertRedirect('/admin/akun');

        // Logout dan login ulang dengan username & password baru
        $this->post('/admin/logout')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'username' => 'adminbaru1',
            'password' => 'rahasia99',
        ])->assertRedirect('/admin/produk');

        $this->assertAuthenticatedAs($admin->fresh(), 'admin');
    }
}
