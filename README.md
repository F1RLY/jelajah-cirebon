Saya sedang membuat aplikasi Laravel untuk lomba IT Competition 2026 dari HIMATIF Polindra.

Konsep aplikasi:

- Nama: Jelajah Cirebon
- Tema: Budaya dan Pariwisata
- Tujuan: menjadi pusat informasi digital tentang budaya, sejarah, destinasi wisata, kuliner, berita, dan agenda Cirebon.
- Target pengguna: masyarakat lokal, wisatawan, pelajar, mahasiswa, dan orang yang ingin mempelajari budaya Cirebon.
- Wilayah awal: Kota Cirebon dan Kabupaten Cirebon.
- Stack: Laravel, Blade, Tailwind CSS atau CSS yang sudah tersedia di project, dan database bawaan project.
- Arsitektur: Laravel monolith.

## Warna dan Gaya Desain

Jelajah Cirebon menggunakan gaya visual modern dengan sentuhan tradisional untuk mencerminkan identitas budaya Cirebon, tetap nyaman digunakan oleh masyarakat dan wisatawan.

### Palet Warna

| Elemen              | Warna yang digunakan           | Fungsi                                              |
| ------------------- | ------------------------------ | --------------------------------------------------- |
| Warna utama         | Cream dan putih gading         | Latar belakang utama dan area konten                |
| Warna aksen         | Terracotta atau cokelat hangat | Tombol, tautan penting, label, dan elemen penekanan |
| Warna pendukung     | Hijau tua atau slate gelap     | Navigasi, teks utama, footer, dan kontras visual    |
| Warna teks sekunder | Slate atau abu-abu hangat      | Deskripsi, metadata, dan teks pendukung             |

### Prinsip Desain

- Menggabungkan tampilan modern, bersih, dan mudah dinavigasi dengan nuansa budaya Cirebon.
- Menggunakan tipografi serif untuk judul agar terasa berkarakter dan sans-serif untuk isi agar mudah dibaca.
- Menampilkan foto budaya, destinasi, dan kuliner yang relevan serta memiliki izin penggunaan.
- Menggunakan layout yang rapi dengan ruang kosong yang cukup agar informasi tidak terasa padat.
- Menyediakan tampilan responsif untuk HP, tablet, dan laptop.
- Menjaga konsistensi warna, tombol, kartu informasi, navigasi, dan komponen pada halaman publik maupun admin.
- Menonjolkan konten lokal seperti sejarah, Tari Topeng Cirebon, Batik Mega Mendung, keraton, destinasi wisata, dan kuliner khas.

### Arah Tampilan Halaman

- **Beranda:** hero section dengan pengenalan Cirebon, konten unggulan, rekomendasi wisata, dan pintasan kategori.
- **Halaman daftar:** kartu informasi dengan foto, judul, kategori, wilayah, dan ringkasan.
- **Halaman detail:** judul yang kuat, foto utama, deskripsi lengkap, informasi lokasi, serta informasi pendukung.
- **Halaman admin:** tampilan sederhana dan fungsional untuk dashboard serta pengelolaan konten.
- **Navigasi:** struktur menu yang jelas agar pengunjung dapat berpindah antara budaya, wisata, kuliner, berita, dan agenda.

### Identitas Visual

Desain harus terasa hangat, informatif, dan dekat dengan masyarakat. Unsur tradisional digunakan sebagai aksen, bukan sebagai hiasan berlebihan, sehingga website tetap terlihat profesional dan relevan untuk pengguna masa kini.

- Fitur MVP yang direncanakan:
    1. Beranda publik.
    2. Daftar dan detail budaya.
    3. Daftar dan detail destinasi wisata.
    4. Daftar kuliner khas Cirebon.
    5. Berita dan agenda budaya.
    6. Pencarian dan filter.
    7. Peta lokasi destinasi atau tombol navigasi eksternal.
    8. Login admin.
    9. CRUD konten budaya, destinasi, kuliner, berita, dan agenda.
    10. Dashboard admin sederhana.

Tugas:

1. Baca struktur project Laravel yang sudah ada sebelum mengubah apa pun.
2. Jangan membuat fitur baru yang belum dibutuhkan.
3. Jangan menambahkan dependency baru jika tidak diperlukan.
4. Jangan menghapus atau merombak kode yang tidak berkaitan.
5. Buat atau perbarui README.md berdasarkan kondisi project yang benar-benar ada, bukan berdasarkan fitur yang hanya direncanakan.

README.md harus berisi:

# Jelajah Cirebon

## Deskripsi

Jelaskan masalah yang ingin diselesaikan, tujuan aplikasi, target pengguna, dan kaitannya dengan tema Budaya dan Pariwisata.

## Fitur

Pisahkan menjadi:

- fitur yang sudah tersedia;
- fitur yang sedang dikembangkan;
- rencana pengembangan.

Jangan mengklaim fitur sudah tersedia jika belum ada di kode.

## Teknologi

Tuliskan versi dan teknologi yang benar-benar terdeteksi dari project:

- PHP;
- Laravel;
- Blade;
- Tailwind atau CSS;
- database;
- library lain yang memang terpasang.

## Persyaratan

Tuliskan kebutuhan menjalankan project, seperti:

- PHP;
- Composer;
- Node.js/npm jika digunakan;
- database.

## Instalasi

Berikan langkah yang dapat dijalankan dari project baru:

1. clone repository;
2. masuk ke folder project;
3. composer install;
4. salin .env.example menjadi .env;
5. php artisan key:generate;
6. konfigurasi database;
7. php artisan migrate atau php artisan migrate --seed jika memang tersedia;
8. npm install dan npm run build jika project menggunakan Vite;
9. php artisan storage:link jika memang diperlukan;
10. php artisan serve.

Gunakan perintah yang sesuai dengan project aktual.

## Akun Demo

Hanya tuliskan akun demo jika akun tersebut benar-benar tersedia melalui seeder atau dokumentasi project. Jangan menulis password palsu.

## Struktur Folder

Jelaskan folder penting yang benar-benar ada, seperti:

- app;
- routes;
- resources/views;
- database;
- public;
- tests.

## Pengujian

Tuliskan cara menjalankan test yang tersedia. Jika belum ada test, tulis bahwa test belum tersedia dan jangan mengarang hasil test.

## Status Project

Jelaskan bagian yang sudah selesai dan bagian yang belum selesai.

## Kontribusi

Berikan aturan kontribusi singkat.

## Lisensi

Jika belum ada LICENSE, tulis bahwa lisensi belum ditentukan. Jangan membuat lisensi tanpa persetujuan.

Selain membuat README.md, periksa masalah session Laravel yang saat ini tidak tersimpan.

Diagnosis harus dilakukan berdasarkan kode dan konfigurasi aktual. Periksa minimal:

1. Apakah route yang membutuhkan session menggunakan middleware `web`.
2. Apakah route didefinisikan di routes/web.php atau routes/api.php.
3. Nilai `SESSION_DRIVER` di .env.
4. Apakah `SESSION_DRIVER=array`, karena driver tersebut tidak menyimpan session antar-request.
5. Apakah APP_KEY sudah tersedia.
6. Apakah config Laravel masih menggunakan cache lama.
7. Apakah folder storage/framework/sessions tersedia dan dapat ditulis.
8. Apakah konfigurasi SESSION_DOMAIN, SESSION_PATH, SESSION_SECURE_COOKIE, dan SESSION_SAME_SITE menyebabkan cookie tidak dikirim.
9. Apakah aplikasi dijalankan melalui host/port yang konsisten.
10. Apakah kode menggunakan session()->put(), session()->flash(), Auth session, atau mekanisme lain dengan benar.
11. Apakah ada redirect yang menyebabkan data session hilang.
12. Apakah masalah hanya terjadi pada development atau juga pada production.

Jangan langsung mengubah banyak file. Temukan penyebab terlebih dahulu.

Jika penyebabnya dapat diperbaiki dengan konfigurasi sederhana, gunakan perbaikan paling kecil. Contoh kemungkinan perbaikan yang boleh dipertimbangkan setelah diverifikasi:

- mengubah SESSION_DRIVER dari array ke file;
- menjalankan php artisan config:clear;
- memastikan APP_KEY tersedia;
- membuat atau memperbaiki folder storage/framework/sessions;
- memastikan route memakai middleware web.

Jangan menampilkan isi rahasia .env. Jangan menyalin APP_KEY, password database, token, atau credential ke README.md.

Setelah perbaikan:

1. Tambahkan test kecil untuk membuktikan session dapat menyimpan dan membaca nilai antar-request, jika struktur test project mendukung.
2. Jalankan test yang relevan.
3. Jalankan pemeriksaan Laravel yang relevan.
4. Laporkan:
    - penyebab session tidak tersimpan;
    - file yang diubah;
    - alasan setiap perubahan;
    - perintah verifikasi yang dijalankan;
    - hasil verifikasi;
    - hal yang belum dapat diverifikasi.

Jika ada asumsi, tuliskan secara eksplisit sebelum mengubah kode.

## clone GitHub
git clone URL_REPOSITORY,
cd jelajah-cirebon,

composer install,

Copy-Item .env.example .env ,
php artisan key:generate ,

npm install ,
npm run build ,

php artisan migrate ,
php artisan serve
