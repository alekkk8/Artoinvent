# Rekap & Handoff Proyek ArtoInvent

Dokumen ini merangkum seluruh pekerjaan yang telah diselesaikan pada aplikasi **ArtoInvent** (Sistem Informasi Manajemen Inventaris Mebel Artojati Jaya Furniture) beserta status lingkungan, konfigurasi deployment, dan catatan lanjutan agar mudah diteruskan oleh agent maupun developer lain.

---

## 1. Gambaran Umum & Acuan
- **Framework**: Laravel `^13.17` (`PHP ^8.3`), Tailwind CSS v4 (`@tailwindcss/vite`), Vite `^8.0.0`.
- **Database**: MySQL (`artoinvent`), sudah dimigrasi & di-seed ke **MySQL Laragon** lokal dan **TiDB Cloud Serverless** (`gateway01.ap-southeast-1.prod.aws.tidbcloud.com:4000`).
- **Acuan**: Dokumen Project Charter & Software Requirement Specification (SRS) ArtoInvent (`ART-001` s.d. `ART-013`) serta desain Figma (14 frame desktop & mobile).
- **Aturan Utama SRS**:
  - Dua peran pengguna: **Admin** (login dengan guard `admin`) dan **Pelanggan** (tanpa akun).
  - Enam kategori furnitur: `Meja`, `Kursi`, `Lemari`, `Rak`, `Tempat tidur`, `Ayunan`.
  - Status ketersediaan: `Tersedia` jika `stok > 0`, `Tidak Tersedia` jika `stok == 0`. **Jumlah stok aktual tidak boleh ditampilkan ke pelanggan**.
  - Tidak ada keranjang belanja, checkout, atau pembayaran daring; konsultasi diarahkan ke WhatsApp toko (`6281329743621` di `config/artoinvent.php`).
  - Editor 2D berfungsi sebagai perencanaan awal, dapat disimpan tanpa login dengan token UUID 36 karakter, dibuka kembali lewat tautan unik, dibagikan ke WhatsApp, dan diunduh sebagai gambar PNG.

---

## 2. Database & Model

### Migrasi (`database/migrations/`)
- `2026_10_06_000001_create_admin_table.php` (`admin`: `id_admin`, `username`, `password`, timestamps)
- `2026_10_06_000002_create_kategori_table.php` (`kategori`: `id_kategori`, `nama_kategori`, `slug`, `deskripsi`, timestamps)
- `2026_10_06_000003_create_produk_table.php` (`produk`: `id_produk`, `id_admin`, `id_kategori`, `nama_produk`, `harga`, `deskripsi`, `stok`, `foto_path`, timestamps)
- `2026_10_06_000004_create_templat_desain_table.php` (`templat_desain`: `id_templat`, `id_kategori`, `nama_templat`, `deskripsi`, `thumbnail_path`, `konfigurasi_default` JSON, `status_aktif`, timestamps)
- `2026_10_06_000005_create_desain_kustom_table.php` (`desain_kustom`: `id_desain`, `id_templat`, `token_tautan` char(36) unique, `nama_rancangan`, `konfigurasi_desain` JSON, timestamps)

### Model (`app/Models/`)
- `Admin.php` — Authenticatable guard `admin`, cast `password => 'hashed'`, `findByUsername()`, `verifyCredentials()`.
- `Kategori.php` — `getAllKategori()`, relasi `produk()`, `templatDesain()`.
- `Produk.php` — `getStatusKetersediaan()`, `isTersedia()`, `getFormattedHargaAttribute()`, `getFotoUrlAttribute()`, `updateStok()`, `updateFotoPath()`.
- `TemplatDesain.php` — `getKonfigurasi()`, relasi `kategori()`, `desainKustom()`.
- `DesainKustom.php` — `generateToken()` (UUID v4 unik 36 karakter), relasi `templat()`.

### Seeder (`database/seeders/DatabaseSeeder.php`)
- Admin default: username `admin`, password `admin1234`.
- 6 kategori resmi + 6 produk contoh dengan foto lokal di `public/images/produk/`.
- 8 templat desain 2D aktif yang mencakup seluruh 6 kategori.

---

## 3. Fitur, Controller, & View yang Sudah Dibuat

### Pelanggan / Publik
- **Katalog & Detail Produk**: `app/Http/Controllers/KatalogController.php`
  - `GET /` & `GET /katalog` (`katalog.index`) — filter kategori & pencarian `?q=`.
  - `GET /katalog/{id}` (`katalog.show`) — detail produk + tombol WhatsApp + ajakan ke editor 2D.
- **Studio Desain 2D**:
  - `app/Http/Controllers/Desain/TemplatDesainController.php` (`GET /desain/templat`) — pilih kategori & templat dengan pratinjau canvas.
  - `app/Http/Controllers/Desain/EditorDesainController.php` (`GET /desain/editor/{id}`) — editor interaktif ukuran, warna, komponen.
  - `app/Http/Controllers/Desain/DesainKustomController.php` (`POST /desain/simpan`, `GET /desain/{token}`) — validasi batas ukuran/warna/komponen sesuai templat, simpan JSON, tampilkan tautan unik, bagikan WhatsApp, dan unduh PNG.
- **Modul JavaScript 2D**:
  - `resources/js/desain/pratinjau.js` (`PratinjauDesain`)
  - `resources/js/desain/editor.js` (`EditorDesain`)
  - `resources/js/desain/unduh-gambar.js` (`UnduhGambarDesain`)
  - Diekspos lewat `resources/js/app.js` sebagai `window.ArtoInventStudio`.
- **Komponen & Layout Pelanggan**:
  - `resources/views/layouts/app.blade.php` & `resources/views/layouts/studio.blade.php`
  - `resources/views/components/footer-pelanggan.blade.php` (khusus tampilan pengguna/pelanggan, tidak tampil di Admin)
  - `resources/views/components/status-ketersediaan.blade.php`
  - `app/View/Components/WhatsAppLink.php` & `resources/views/components/whatsapp-link.blade.php`

### Admin (`middleware('auth:admin')`)
- **Autentikasi**: `app/Http/Controllers/Admin/AuthController.php` (`GET/POST /admin/login`, `POST /admin/logout`) & `resources/views/admin/auth/login.blade.php`.
- **CRUD Produk**: `app/Http/Controllers/Admin/ProdukController.php` (`/admin/produk*`) + modal konfirmasi hapus.
- **Kelola Foto Produk**: `app/Http/Controllers/Admin/FotoProdukController.php` (`GET/POST /admin/produk/{id}/foto`).
- **Kelola Stok**: `app/Http/Controllers/Admin/StokController.php` (`GET /admin/stok`, `GET /admin/stok/{id}/edit`, `PUT /admin/stok/{id}`).
- **Kelola Akun Admin (Ubah Username & Password)**: `app/Http/Controllers/Admin/AkunController.php` (`GET /admin/akun`, `PUT /admin/akun/username`, `PUT /admin/akun/password`) & `resources/views/admin/akun/edit.blade.php`.
- **Layout Admin**: `resources/views/layouts/admin.blade.php`.

### Aset Gambar Lokal (`public/images/`)
- `public/images/logo-artoinvent.png`
- `public/images/produk/{meja-sena,kursi-ranu,lemari-dua-pintu,rak-nara,tempat-tidur-kayana,ayunan-jati}.png`

---

## 4. Konfigurasi Lingkungan & Deployment

### Lokal (Laragon)
- PHP CLI di PATH sistem adalah 8.2.12, sedangkan `composer.json` mensyaratkan **`PHP ^8.3`**. Gunakan PHP 8.3 dari Laragon:
  ```powershell
  C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan test
  ```
- Laravel Boost (`laravel/boost`) sudah terpasang (`composer.json` & `AGENTS.md`).
- Build aset produksi Vite: `npm run build` (output di `public/build/`, dan `/public/build` sudah dihapus dari `.gitignore` agar siap untuk Vercel).

### Vercel + TiDB Cloud
- File serverless sudah ditambahkan:
  - `api/index.php` (membuat `/tmp/views`, `/tmp/cache`, `/tmp/sessions` lalu memanggil `public/index.php`).
  - `vercel.json` (runtime `vercel-php@0.7.3`, routing `/build/*` & `/images/*`, `SESSION_DRIVER=cookie`, `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`).
- Database TiDB Cloud (`artoinvent`) **sudah berhasil dimigrasi dan di-seed** lewat SSL.
- **Catatan penting**:
  - `.gitignore` sudah ditambahkan `/.claude` agar folder `.claude/skills` tidak ikut ter-push ke GitHub.
  - Upload foto produk Admin di Vercel tidak persisten (filesystem serverless read-only) kecuali storage diarahkan ke Cloudflare R2 / AWS S3.
  - Akun **Serv00.com** sedang menunggu approval (72 jam) sebagai alternatif hosting PHP + MySQL dengan disk persisten.

---

## 5. Status Pengujian Terakhir
- `php artisan test` terakhir dijalankan setelah seluruh fitur & konfigurasi Vercel ditambahkan: **11 tests passed (84 assertions)** pada `tests/Feature/ArtoInventTest.php` dan `tests/Feature/ExampleTest.php`.

---

## 6. Yang Belum / Bisa Dilanjutkan Berikutnya
1. Kembalikan `.env` lokal ke MySQL Laragon (`127.0.0.1:3306`, db `artoinvent`, user `root`, password kosong) jika sebelumnya diubah ke TiDB Cloud untuk migrasi.
2. Commit & push seluruh perubahan terbaru (`api/index.php`, `vercel.json`, `public/build`, `.gitignore`, `HANDOFF.md`) ke GitHub (`alekkk8/Artoinvent`).
3. Deploy di Vercel dan isi Environment Variables (`APP_KEY`, `APP_URL`, `DB_*` TiDB Cloud).
4. Login Admin pertama kali di produksi dan **ganti username + password default** lewat menu `/admin/akun`.
5. *(Opsional)* Jika tetap memakai Vercel jangka panjang dan butuh upload foto produk oleh Admin secara permanen, integrasikan `FILESYSTEM_DISK=s3` dengan Cloudflare R2 / AWS S3.
