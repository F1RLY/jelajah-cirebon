# Progress Jelajah Cirebon

Tanggal pembaruan: 2026-12-01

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
