# Progress Jelajah Cirebon

Tanggal pembaruan: 2026-12-03

## 1. Perbaikan Animasi Scroll Halaman Publik

- Memperbaiki `IntersectionObserver` di `resources/js/app.js` agar elemen yang sudah tampil (`is-visible`) tidak disembunyikan lagi saat scroll naik/turun (`observer.unobserve(entry.target)`).

## 2. Integrasi Halaman Publik ke Database MySQL

- Menambahkan controller publik di `app/Http/Controllers/Public/`:
    - `HomeController` (destinasi unggulan dan agenda terdekat berstatus `published`).
    - `CultureController` (daftar budaya dengan filter pencarian, kategori, wilayah, serta halaman detail).
    - `DestinationController` (daftar destinasi dengan filter pencarian, kategori, wilayah, serta halaman detail lokasi/jam/tiket/koordinat).
    - `CulinaryController` (daftar kuliner dengan filter pencarian, kategori, wilayah).
    - `ArticleController` (daftar berita dengan pencarian, halaman agenda, dan detail berita).
- Memperbarui `routes/web.php` dari `Route::view` ke controller publik.
- Memperbarui komponen `filter-bar` (form `GET` dinamis + tombol reset) dan `content-card` (dukungan `storage/` dan gambar fallback) serta seluruh halaman publik.
- Menyeragamkan konfigurasi testing di `phpunit.xml` agar memakai MySQL (`jelajah-cirebon_test`) dan menghapus `database/database.sqlite`.

## 3. Autentikasi Admin, Lupa Password & Dashboard

- Menambahkan kolom `role` (default `'admin'`) pada tabel `users` melalui migrasi `2026_12_01_065447_add_role_to_users_table.php` dan helper `isAdmin()` di `app/Models/User.php`.
- Menyiapkan akun admin default di `database/seeders/DatabaseSeeder.php` (`admin@gmail.com` / `password`).
- Membuat `Admin\AuthController` (login, logout, lupa password, reset password) dan `Admin\DashboardController` (statistik konten, berita terbaru, agenda terdekat).
- Memperbarui `bootstrap/app.php` untuk redirect guest/user admin serta membatasi custom exception renderer ke `HttpExceptionInterface`.
- Membuat tampilan `admin/auth/login.blade.php`, `admin/auth/forgot-password.blade.php`, `admin/auth/reset-password.blade.php`, dan `admin/dashboard.blade.php`.

## 4. Panel Admin CRUD & Desain Sidebar

- Membuat 6 controller CRUD di `app/Http/Controllers/Admin/` (`CategoryController`, `CultureController`, `DestinationController`, `CulinaryController`, `ArticleController`, `EventController`) lengkap dengan validasi slug dan upload/hapus gambar di disk `public`.
- Menjalankan `php artisan storage:link` agar media publik dapat diakses.
- Mendesain ulang `resources/views/layouts/admin.blade.php` dengan:
    - Sidebar fixed (`md:fixed`), navigasi scrollable internal dengan penyimpanan posisi scroll (`sessionStorage`), serta profil dan tombol **Sign Out** di sidebar kiri bawah.
    - Corak CSS (`.cirebon-batik-trim`, `.cirebon-sidebar-lattice` di `resources/css/app.css`), pemisah ornamen wajik, serta awan Megamendung `images/hiasan1.webp` dan logo `images/icon.webp`.

## 5. Pengujian

- Menambahkan test fitur: `PublicPagesTest`, `AdminAuthAndDashboardTest`, `AdminCrudTest`, serta penyesuaian `ExampleTest`.
- Seluruh test (`17 passed, 114 assertions`), Pint, dan `npm run build` telah lolos.

## 6. Penyempurnaan UI Halaman Publik, Popup Detail & Tentang Cirebon

- **Halaman Tentang Cirebon (`resources/views/pages/public/about.blade.php`)**:
    - Memperbarui teks hero (_Cirebon merupakan wilayah pesisir... Caruban_) dan narasi _Mengenal Cirebon lebih dekat_.
    - Menambahkan 3 kartu ringkasan identitas (_Julukan_, _Wilayah_, _Kawasan_) dengan efek hover naik-turun, serta bagian **Letak & Pembagian Wilayah** (_Kota Cirebon_ dan _Kabupaten Cirebon_ beserta batas geografisnya).
- **Halaman Agenda & Berita Terpadu (`app/Http/Controllers/Public/ArticleController.php`, `resources/views/pages/public/articles/agenda.blade.php`, `index.blade.php`)**:
    - Menampilkan daftar **Agenda & Perayaan** (gaya kartu tanggal seperti di Beranda) sekaligus **Berita & Cerita** dalam satu halaman dengan tab filter interaktif (_Semua_, _Agenda & Perayaan_, _Berita & Cerita_) dan pencarian.
- **Popup / Modal Detail Tanpa Pindah Halaman (`resources/views/layouts/public.blade.php`, `resources/js/app.js`)**:
    - Membuat modal detail berukuran lega (`max-w-5xl`, layout 2 kolom, margin responsif) untuk menampilkan detail lengkap **Agenda**, **Berita**, **Wisata** (termasuk jam operasional, tiket, alamat, fasilitas, dan tautan Google Maps), **Budaya**, dan **Kuliner** langsung di halaman yang sama.
    - Menghubungkan komponen `content-card.blade.php`, halaman `home.blade.php`, `cultures/index.blade.php`, `destinations/index.blade.php`, `culinary/index.blade.php`, `articles/agenda.blade.php`, dan `articles/index.blade.php` ke popup detail.
- **Konsistensi Desain & Aksen Mega Mendung**:
    - Menambahkan `withCount` kategori di `DestinationController` dan `CulinaryController` serta menyelaraskan bar kategori cepat dan banner tematik di halaman Wisata dan Kuliner.
    - Menambahkan aksen motif batik Mega Mendung (`images/hiasan1.webp`) pada seluruh bagian berlatar hijau tua (`#173d36`) di `home.blade.php`, `about.blade.php`, `cultures/index.blade.php`, `destinations/index.blade.php`, dan `culinary/index.blade.php`.
- **Konten Seeder (`database/seeders/ContentSeeder.php`) & Build**:
    - Memperkaya deskripsi Budaya, Wisata, Kuliner, Berita, serta menambahkan agenda **Tradisi Panjang Jimat (Pelal)** dan **Pesta Laut Nadran**.
    - Menjalankan `npm run build` dan `php artisan view:clear` untuk kompilasi aset terbaru.

## 7. Navigasi Google Maps Geolokasi, Detail Wisata Terpisah & Daftar Fasilitas Vertikal

- **Halaman Detail Wisata Terpisah (`resources/views/pages/public/destinations/index.blade.php`, `show.blade.php`, `home.blade.php`)**:
    - Mengembalikan kartu destinasi pada Beranda dan Daftar Wisata agar langsung membuka halaman detail wisata (`destinations/show.blade.php`) alih-alih popup modal.
    - Memperbarui tampilan **Fasilitas** di `destinations/show.blade.php` dari paragraf koma menjadi daftar vertikal berbaris dengan garis pemisah tipis (`divide-y`) antar item.
- **Navigasi Google Maps Otomatis via Geolocation API (`resources/js/app.js`, `resources/views/layouts/public.blade.php`)**:
    - Menambahkan handler `[data-maps-navigate]` yang meminta izin lokasi pengguna terlebih dahulu sebelum membuka tab baru Google Maps (tanpa membuka tab kosong di awal dan tanpa menggeser tab Jelajah Cirebon).
    - Jika izin lokasi diberikan dan koordinat berhasil didapat, langsung membuka rute Google Maps (`dir/?api=1&origin=...&destination=...`) di tab baru; jika perangkat _timeout_ atau sinyal lokasi tidak tersedia setelah izin diberikan, otomatis mengarah ke rute tujuan (`dir/?api=1&destination=...`) agar Google Maps mendeteksi posisi pengguna.
    - Jika izin lokasi ditolak (`PERMISSION_DENIED`) atau popup diblokir browser setelah proses asinkron, menampilkan popup konfirmasi (`#maps-permission-modal`) dengan opsi **Batal & Minta Izin Lagi** atau **Lanjutkan ke Maps** (membuka titik lokasi tujuan `search/?api=1&query=...` di tab baru).
- **Koordinat Destinasi Seeder (`database/seeders/ContentSeeder.php`) & Build**:
    - Menambahkan koordinat `latitude` dan `longitude` untuk **Keraton Kasepuhan**, **Masjid Agung Sang Cipta Rasa**, dan **Pesisir Cirebon**, serta fallback tujuan berbasis alamat/nama jika koordinat kosong.
    - Menjalankan `npm run build` dan `php artisan view:clear`.

# 8 maps berhasil tapi belum bisa karena pake google api key dan perlu bayar

- rencana pake openstreet dan google maps jika bisa semoga bisa
