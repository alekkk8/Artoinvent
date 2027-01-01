<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\TemplatDesain;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::updateOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin1234')]
        );

        $kategoriData = [
            ['nama_kategori' => 'Meja', 'slug' => 'meja', 'deskripsi' => 'Berbagai pilihan meja makan, kerja, dan ruang tamu berbahan kayu pilihan.'],
            ['nama_kategori' => 'Kursi', 'slug' => 'kursi', 'deskripsi' => 'Kursi santai dan kursi makan dengan konstruksi kokoh dan ergonomis.'],
            ['nama_kategori' => 'Lemari', 'slug' => 'lemari', 'deskripsi' => 'Lemari pakaian dan penyimpanan dengan desain rapi dan tahan lama.'],
            ['nama_kategori' => 'Rak', 'slug' => 'rak', 'deskripsi' => 'Rak buku dan rak pajangan minimalis untuk ruang keluarga maupun kerja.'],
            ['nama_kategori' => 'Tempat tidur', 'slug' => 'tempat-tidur', 'deskripsi' => 'Rangka tempat tidur kayu jati yang nyaman dan elegan.'],
            ['nama_kategori' => 'Ayunan', 'slug' => 'ayunan', 'deskripsi' => 'Ayunan taman dan teras berbahan kayu jati tahan cuaca.'],
        ];

        $kategories = [];
        foreach ($kategoriData as $item) {
            $kategories[$item['slug']] = Kategori::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $produkData = [
            [
                'slug_kategori' => 'meja',
                'nama_produk' => 'Meja makan Sena',
                'harga' => 2450000.00,
                'deskripsi' => 'Meja makan dengan karakter kayu yang hangat dan bentuk sederhana. Cocok menjadi pusat kebersamaan di ruang makan Anda.',
                'stok' => 8,
                'foto_path' => 'images/produk/meja-sena.png',
            ],
            [
                'slug_kategori' => 'kursi',
                'nama_produk' => 'Kursi santai Ranu',
                'harga' => 1250000.00,
                'deskripsi' => 'Kursi santai kayu jati dengan sandaran ergonomis dan bantalan nyaman untuk ruang keluarga atau teras.',
                'stok' => 12,
                'foto_path' => 'images/produk/kursi-ranu.png',
            ],
            [
                'slug_kategori' => 'lemari',
                'nama_produk' => 'Lemari dua pintu',
                'harga' => 3800000.00,
                'deskripsi' => 'Lemari pakaian dua pintu dengan sekat luas dan laci bawah, dibuat dari kayu jati pilihan.',
                'stok' => 0,
                'foto_path' => 'images/produk/lemari-dua-pintu.png',
            ],
            [
                'slug_kategori' => 'rak',
                'nama_produk' => 'Rak buku Nara',
                'harga' => 1650000.00,
                'deskripsi' => 'Rak buku terbuka lima susun dengan proporsi ramping yang hemat tempat.',
                'stok' => 5,
                'foto_path' => 'images/produk/rak-nara.png',
            ],
            [
                'slug_kategori' => 'tempat-tidur',
                'nama_produk' => 'Tempat tidur Kayana',
                'harga' => 4500000.00,
                'deskripsi' => 'Rangka tempat tidur minimalis dengan headboard kayu solid dan struktur penopang kuat.',
                'stok' => 3,
                'foto_path' => 'images/produk/tempat-tidur-kayana.png',
            ],
            [
                'slug_kategori' => 'ayunan',
                'nama_produk' => 'Ayunan taman Jati',
                'harga' => 2950000.00,
                'deskripsi' => 'Ayunan taman dua dudukan dengan rangka kayu jati kokoh dan rantai gantung baja.',
                'stok' => 0,
                'foto_path' => 'images/produk/ayunan-jati.png',
            ],
        ];

        foreach ($produkData as $item) {
            Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                [
                    'id_admin' => $admin->id_admin,
                    'id_kategori' => $kategories[$item['slug_kategori']]->id_kategori,
                    'harga' => $item['harga'],
                    'deskripsi' => $item['deskripsi'],
                    'stok' => $item['stok'],
                    'foto_path' => $item['foto_path'],
                ]
            );
        }

        $warnaStandar = [
            ['id' => 'natural', 'nama' => 'Natural', 'hex' => '#b78a5e', 'apron' => '#c7a27a', 'aksen' => '#966b47'],
            ['id' => 'walnut', 'nama' => 'Jati Tua', 'hex' => '#78543b', 'apron' => '#8e664a', 'aksen' => '#593d2a'],
            ['id' => 'espresso', 'nama' => 'Gelap Arang', 'hex' => '#3b3e38', 'apron' => '#4f534b', 'aksen' => '#262824'],
            ['id' => 'krem', 'nama' => 'Krem Kapur', 'hex' => '#e6dbc8', 'apron' => '#efe7d8', 'aksen' => '#bfb199'],
        ];

        $templatData = [
            [
                'slug_kategori' => 'meja',
                'nama_templat' => 'Meja makan',
                'deskripsi' => 'Persegi panjang · 4 kaki',
                'konfigurasi_default' => [
                    'bentuk' => 'meja_makan',
                    'ukuran' => [
                        'panjang' => ['min' => 100, 'max' => 240, 'default' => 160],
                        'lebar' => ['min' => 60, 'max' => 120, 'default' => 80],
                        'tinggi' => ['min' => 65, 'max' => 85, 'default' => 75],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'natural',
                    'komponen_tersedia' => [
                        ['id' => 'kaki_lurus', 'label' => 'Kaki lurus', 'default' => true],
                        ['id' => 'rak_bawah', 'label' => 'Rak bawah', 'default' => false],
                    ],
                ],
            ],
            [
                'slug_kategori' => 'meja',
                'nama_templat' => 'Meja kerja',
                'deskripsi' => 'Permukaan lebar · 1 laci',
                'konfigurasi_default' => [
                    'bentuk' => 'meja_kerja',
                    'ukuran' => [
                        'panjang' => ['min' => 100, 'max' => 200, 'default' => 140],
                        'lebar' => ['min' => 55, 'max' => 90, 'default' => 70],
                        'tinggi' => ['min' => 70, 'max' => 80, 'default' => 75],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'natural',
                    'komponen_tersedia' => [
                        ['id' => 'laci_kanan', 'label' => 'Laci samping', 'default' => true],
                        ['id' => 'penyangga_kaki', 'label' => 'Palang kaki', 'default' => false],
                    ],
                ],
            ],
            [
                'slug_kategori' => 'meja',
                'nama_templat' => 'Meja tamu',
                'deskripsi' => 'Rendah · Rak majalah',
                'konfigurasi_default' => [
                    'bentuk' => 'meja_tamu',
                    'ukuran' => [
                        'panjang' => ['min' => 80, 'max' => 150, 'default' => 110],
                        'lebar' => ['min' => 45, 'max' => 80, 'default' => 60],
                        'tinggi' => ['min' => 35, 'max' => 55, 'default' => 45],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'walnut',
                    'komponen_tersedia' => [
                        ['id' => 'rak_bawah', 'label' => 'Rak majalah', 'default' => true],
                        ['id' => 'tepi_lengkung', 'label' => 'Sudut halus', 'default' => false],
                    ],
                ],
            ],
            [
                'slug_kategori' => 'kursi',
                'nama_templat' => 'Kursi santai',
                'deskripsi' => 'Sandaran miring · Sandaran tangan',
                'konfigurasi_default' => [
                    'bentuk' => 'kursi_santai',
                    'ukuran' => [
                        'panjang' => ['min' => 55, 'max' => 85, 'default' => 68],
                        'lebar' => ['min' => 55, 'max' => 85, 'default' => 65],
                        'tinggi' => ['min' => 70, 'max' => 105, 'default' => 85],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'natural',
                    'komponen_tersedia' => [
                        ['id' => 'sandaran_tangan', 'label' => 'Sandaran tangan', 'default' => true],
                        ['id' => 'bantalan_duduk', 'label' => 'Bantalan duduk', 'default' => true],
                    ],
                ],
            ],
            [
                'slug_kategori' => 'lemari',
                'nama_templat' => 'Lemari dua pintu',
                'deskripsi' => 'Dua pintu · Laci bawah',
                'konfigurasi_default' => [
                    'bentuk' => 'lemari_dua_pintu',
                    'ukuran' => [
                        'panjang' => ['min' => 80, 'max' => 160, 'default' => 110],
                        'lebar' => ['min' => 45, 'max' => 70, 'default' => 55],
                        'tinggi' => ['min' => 160, 'max' => 230, 'default' => 200],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'walnut',
                    'komponen_tersedia' => [
                        ['id' => 'laci_bawah', 'label' => 'Laci bawah', 'default' => true],
                        ['id' => 'cermin_pintu', 'label' => 'Cermin pintu', 'default' => false],
                    ],
                ],
            ],
            [
                'slug_kategori' => 'rak',
                'nama_templat' => 'Rak buku 4 susun',
                'deskripsi' => 'Terbuka · 4 ambalan',
                'konfigurasi_default' => [
                    'bentuk' => 'rak_buku',
                    'ukuran' => [
                        'panjang' => ['min' => 60, 'max' => 140, 'default' => 90],
                        'lebar' => ['min' => 28, 'max' => 45, 'default' => 35],
                        'tinggi' => ['min' => 120, 'max' => 210, 'default' => 165],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'natural',
                    'komponen_tersedia' => [
                        ['id' => 'panel_belakang', 'label' => 'Panel belakang', 'default' => true],
                        ['id' => 'laci_bawah', 'label' => 'Laci bawah', 'default' => false],
                    ],
                ],
            ],
            [
                'slug_kategori' => 'tempat-tidur',
                'nama_templat' => 'Tempat tidur minimalis',
                'deskripsi' => 'Headboard panel · Rangka kokoh',
                'konfigurasi_default' => [
                    'bentuk' => 'tempat_tidur',
                    'ukuran' => [
                        'panjang' => ['min' => 180, 'max' => 220, 'default' => 200],
                        'lebar' => ['min' => 100, 'max' => 200, 'default' => 160],
                        'tinggi' => ['min' => 80, 'max' => 130, 'default' => 105],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'natural',
                    'komponen_tersedia' => [
                        ['id' => 'headboard_tinggi', 'label' => 'Headboard tinggi', 'default' => true],
                        ['id' => 'laci_kolong', 'label' => 'Laci kolong', 'default' => false],
                    ],
                ],
            ],
            [
                'slug_kategori' => 'ayunan',
                'nama_templat' => 'Ayunan taman',
                'deskripsi' => 'Rangka A-frame · Kanopi opsional',
                'konfigurasi_default' => [
                    'bentuk' => 'ayunan_taman',
                    'ukuran' => [
                        'panjang' => ['min' => 130, 'max' => 220, 'default' => 170],
                        'lebar' => ['min' => 90, 'max' => 140, 'default' => 115],
                        'tinggi' => ['min' => 165, 'max' => 210, 'default' => 185],
                    ],
                    'warna_tersedia' => $warnaStandar,
                    'warna_default' => 'walnut',
                    'komponen_tersedia' => [
                        ['id' => 'kanopi_atas', 'label' => 'Kanopi atas', 'default' => true],
                        ['id' => 'sandaran_tangan', 'label' => 'Sandaran tangan', 'default' => true],
                    ],
                ],
            ],
        ];

        foreach ($templatData as $item) {
            TemplatDesain::updateOrCreate(
                ['nama_templat' => $item['nama_templat']],
                [
                    'id_kategori' => $kategories[$item['slug_kategori']]->id_kategori,
                    'deskripsi' => $item['deskripsi'],
                    'thumbnail_path' => null,
                    'konfigurasi_default' => $item['konfigurasi_default'],
                    'status_aktif' => true,
                ]
            );
        }
    }
}
