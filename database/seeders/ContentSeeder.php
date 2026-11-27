<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Culinary;
use App\Models\Culture;
use App\Models\Destination;
use App\Models\Event;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $cultureCategory = Category::updateOrCreate(
            ['slug' => 'kesenian'],
            ['name' => 'Kesenian', 'type' => 'culture'],
        );
        $historyCategory = Category::updateOrCreate(
            ['slug' => 'sejarah'],
            ['name' => 'Sejarah', 'type' => 'culture'],
        );
        $destinationCategory = Category::updateOrCreate(
            ['slug' => 'wisata-sejarah'],
            ['name' => 'Wisata Sejarah', 'type' => 'destination'],
        );
        $religiousCategory = Category::updateOrCreate(
            ['slug' => 'wisata-religi'],
            ['name' => 'Wisata Religi', 'type' => 'destination'],
        );
        $culinaryCategory = Category::updateOrCreate(
            ['slug' => 'kuliner-khas'],
            ['name' => 'Kuliner Khas', 'type' => 'culinary'],
        );

        Culture::updateOrCreate(
            ['slug' => 'batik-mega-mendung'],
            [
                'category_id' => $cultureCategory->id,
                'title' => 'Batik Mega Mendung',
                'excerpt' => 'Motif awan berlapis yang menjadi identitas visual Cirebon.',
                'description' => 'Batik Mega Mendung adalah salah satu karya budaya Cirebon yang dikenal melalui bentuk awan berlapis dan warna yang kuat.',
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culture::updateOrCreate(
            ['slug' => 'tari-topeng-cirebon'],
            [
                'category_id' => $cultureCategory->id,
                'title' => 'Tari Topeng Cirebon',
                'excerpt' => 'Kesenian tari yang menghadirkan karakter melalui topeng.',
                'description' => 'Tari Topeng Cirebon menyampaikan karakter dan cerita melalui gerak tari, musik, serta ragam topeng.',
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culture::updateOrCreate(
            ['slug' => 'keraton-kasepuhan'],
            [
                'category_id' => $historyCategory->id,
                'title' => 'Keraton Kasepuhan',
                'excerpt' => 'Ruang sejarah yang merekam perjalanan panjang Cirebon.',
                'description' => 'Keraton Kasepuhan menjadi salah satu tempat penting untuk mengenal sejarah, arsitektur, dan kebudayaan Cirebon.',
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );

        Destination::updateOrCreate(
            ['slug' => 'keraton-kasepuhan'],
            [
                'category_id' => $destinationCategory->id,
                'title' => 'Keraton Kasepuhan',
                'excerpt' => 'Menelusuri halaman dan arsitektur bersejarah Cirebon.',
                'description' => 'Keraton Kasepuhan menyimpan jejak sejarah, arsitektur, dan perkembangan budaya Cirebon.',
                'region' => 'Kota Cirebon',
                'address' => null,
                'facilities' => 'Area informasi dan area kunjungan.',
                'ticket_info' => 'Informasi tiket mengikuti ketentuan pengelola.',
                'opening_hours' => 'Informasi jam operasional mengikuti ketentuan pengelola.',
                'status' => 'published',
            ],
        );
        Destination::updateOrCreate(
            ['slug' => 'masjid-agung-sang-cipta-rasa'],
            [
                'category_id' => $religiousCategory->id,
                'title' => 'Masjid Agung Sang Cipta Rasa',
                'excerpt' => 'Ruang ibadah bersejarah dengan arsitektur dan tradisi yang kuat.',
                'description' => 'Masjid Agung Sang Cipta Rasa merupakan bagian penting dari lanskap sejarah dan religi Cirebon.',
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Destination::updateOrCreate(
            ['slug' => 'pesisir-cirebon'],
            [
                'category_id' => $destinationCategory->id,
                'title' => 'Pesisir Cirebon',
                'excerpt' => 'Menikmati suasana pesisir dan langit senja di utara Cirebon.',
                'description' => 'Kawasan pesisir Cirebon menghadirkan suasana terbuka untuk menikmati perjalanan dan pemandangan laut.',
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );

        Culinary::updateOrCreate(
            ['slug' => 'empal-gentong'],
            [
                'category_id' => $culinaryCategory->id,
                'title' => 'Empal Gentong',
                'excerpt' => 'Hidangan berkuah santan dengan rempah yang hangat.',
                'description' => 'Empal Gentong merupakan kuliner khas Cirebon dengan kuah kaya rempah dan cita rasa yang kuat.',
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culinary::updateOrCreate(
            ['slug' => 'nasi-jamblang'],
            [
                'category_id' => $culinaryCategory->id,
                'title' => 'Nasi Jamblang',
                'excerpt' => 'Nasi dengan pilihan lauk yang disajikan dalam daun jati.',
                'description' => 'Nasi Jamblang dikenal melalui cara penyajian menggunakan daun jati dan pilihan lauk yang beragam.',
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culinary::updateOrCreate(
            ['slug' => 'tahu-gejrot'],
            [
                'category_id' => $culinaryCategory->id,
                'title' => 'Tahu Gejrot',
                'excerpt' => 'Jajanan tahu dengan kuah gula merah, bawang, dan cabai.',
                'description' => 'Tahu Gejrot menyatukan rasa gurih, manis, asam, dan pedas dalam satu sajian sederhana.',
                'region' => 'Kabupaten Cirebon',
                'status' => 'published',
            ],
        );

        Article::updateOrCreate(
            ['slug' => 'merawat-cerita-lokal'],
            [
                'title' => 'Merawat Cerita Lokal Lewat Generasi Baru',
                'excerpt' => 'Cerita budaya akan terus hidup ketika generasi baru ikut mengenalnya.',
                'content' => 'Jelajah Cirebon membuka ruang untuk mengenal dan merawat cerita lokal melalui informasi yang mudah diakses.',
                'status' => 'published',
                'published_at' => now(),
            ],
        );
        Article::updateOrCreate(
            ['slug' => 'tiga-alasan-perjalanan'],
            [
                'title' => 'Tiga Alasan Memulai Perjalanan dari Kota',
                'excerpt' => 'Rangkaian pengalaman untuk mengenal Cirebon dari pusat sejarahnya.',
                'content' => 'Perjalanan mengenal Cirebon dapat dimulai dari ruang sejarah, kuliner, dan kehidupan masyarakatnya.',
                'status' => 'published',
                'published_at' => now(),
            ],
        );
        Article::updateOrCreate(
            ['slug' => 'rasa-yang-diwariskan'],
            [
                'title' => 'Rasa yang Diwariskan di Meja Makan',
                'excerpt' => 'Membaca memori keluarga dan identitas daerah melalui kuliner khas.',
                'content' => 'Kuliner khas Cirebon menyimpan cerita keluarga, kebiasaan, dan identitas daerah yang diwariskan.',
                'status' => 'published',
                'published_at' => now(),
            ],
        );

        Event::updateOrCreate(
            ['slug' => 'festival-budaya-dan-ruang-kreatif'],
            [
                'title' => 'Festival Budaya dan Ruang Kreatif Cirebon',
                'description' => 'Agenda budaya dan ruang kreatif yang mempertemukan masyarakat dengan karya lokal.',
                'region' => 'Kota Cirebon',
                'location' => 'Kota Cirebon',
                'event_date' => now()->addMonth(),
                'status' => 'published',
            ],
        );
        Event::updateOrCreate(
            ['slug' => 'menyusuri-sejarah-pusat-kota'],
            [
                'title' => 'Menyusuri Sejarah di Pusat Kota',
                'description' => 'Kegiatan jelajah untuk mengenal ruang dan bangunan bersejarah di pusat kota.',
                'region' => 'Kota Cirebon',
                'location' => 'Pusat Kota Cirebon',
                'event_date' => now()->addWeeks(2),
                'status' => 'published',
            ],
        );
    }
}
