# Jelajah Cirebon

**Jelajah Cirebon** adalah platform web informasi budaya, sejarah, destinasi wisata, kuliner khas, serta agenda & berita Kota dan Kabupaten Cirebon (_Caruban Nagari_).

---

## Fitur Utama

### Halaman Publik

- **Beranda**: Hero slider ikon Cirebon, kategori eksplorasi, destinasi unggulan, dan agenda mendatang.
- **Budaya & Tradisi (`/budaya`)**: Informasi kesenian, keraton, batik, dan tradisi khas Cirebon beserta filter kategori & wilayah.
- **Destinasi Wisata (`/destinasi`)**: Daftar tempat wisata lengkap dengan galeri foto, jam operasional, informasi tiket, fasilitas, koordinat peta, dan tautan rute Google Maps.
- **Kuliner Khas (`/kuliner`)**: Ragam kuliner pesisir Cirebon lengkap dengan jam operasional, kisaran harga, dan fasilitas.
- **Agenda & Berita (`/berita/agenda`)**: Kalender acara budaya dan warta terbaru seputar Cirebon.
- **Tentang Cirebon (`/tentang-cirebon`)**: Profil sejarah, letak geografis, serta pembagian wilayah Kota dan Kabupaten Cirebon.

### Panel Admin (`/admin`)

- Manajemen **Kategori, Budaya, Destinasi, Kuliner, Berita, dan Agenda**.
- **Isi Otomatis Data Lokasi**: Mendukung pencarian nama tempat, koordinat, atau tautan Google Maps menggunakan kombinasi **Foursquare Places API**, **Geoapify**, **OpenStreetMap (Nominatim)**, dan **Wikipedia API**.
- **Optimasi Gambar Otomatis**: Setiap gambar yang diunggah otomatis dikonversi ke format `.webp` dan disimpan terstruktur di `public/images/`.

---

## Teknologi yang Digunakan

- **Backend**: Laravel (PHP 8.3)
- **Frontend**: Blade, Tailwind CSS, Vite
- **Database**: MySQL
- **Integrasi Peta & Konten**: OpenStreetMap (Nominatim), Geoapify, Foursquare Places API, Wikipedia API

---

## Persyaratan Sistem

- PHP >= 8.2 (disarankan PHP 8.3) dengan ekstensi `gd` / `imagick` aktif
- Composer
- Node.js & npm
- MySQL (laragon/xampp)

---

## Panduan Instalasi

1. **Clone repository**

    ```bash
    git clone https://github.com/F1RLY/jelajah-cirebon
    cd jelajah-cirebon
    ```

2. **Install dependensi PHP dan JavaScript**

    ```bash
    composer install
    npm install
    ```

3. **Salin file `.env` dan buat application key**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Konfigurasi database di `.env`**
   Buat database baru di MySQL/phpMyAdmin bernama `jelajah-cirebon`, lalu sesuaikan `.env`:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=jelajah-cirebon
    DB_USERNAME=root
    DB_PASSWORD=
    ```

    _(Opsional)_ Jika ingin mengaktifkan fitur auto-fill dari Geoapify atau Foursquare, tambahkan API key gratis pada `.env`:

    ```env
    GEOAPIFY_API_KEY=
    FOURSQUARE_API_KEY=
    ```

5. **Jalankan migrasi dan seeder database**

    ```bash
    php artisan migrate --seed
    ```

    _(Jika database sudah ada dan hanya ingin memperbarui data konten lokal `.webp`, jalankan `php artisan db:seed --class=LocalWebpContentSeeder`.)_

6. **Build aset frontend**

    ```bash
    npm run build
    ```

7. **Jalankan server lokal**
    ```bash
    php artisan serve
    ```
    Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Admin Default

- **URL Login**: `http://127.0.0.1:8000/admin/login`
- **Email**: `admin@gmail.com`
- **Password**: `password`
