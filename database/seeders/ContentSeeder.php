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
                'description' => "Pengertian: Batik Mega Mendung adalah mahakarya seni kriya khas Cirebon yang dikenal dengan motif awan bergelung berlapis dan perpaduan gradasi tujuh tingkatan warna.\n\nMakna Filosofis: Motif awan mendung pembawa hujan melambangkan kesejukan hati, ketenangan jiwa, serta kemampuan seorang pemimpin atau manusia untuk mengendalikan amarah di tengah berbagai situasi kehidupan. Sentra pembuatannya berpusat di Kampung Batik Trusmi, Plered.",
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culture::updateOrCreate(
            ['slug' => 'tari-topeng-cirebon'],
            [
                'category_id' => $cultureCategory->id,
                'title' => 'Tari Topeng Cirebon',
                'excerpt' => 'Kesenian tari sakral yang menghadirkan lima karakter watak manusia melalui topeng.',
                'description' => "Pengertian: Tari Topeng Cirebon adalah seni pertunjukan klasik khas pesisir utara yang berkembang sejak era Kesultanan Cirebon sebagai media dakwah dan refleksi budi pekerti.\n\nLima Watak Topeng (Panca Wanda): Pementasan menampilkan lima karakter berurutan mulai dari Panji (kesucian bayi), Samba (keceriaan remaja), Rumyang (keraguan kedewasaan), Tumenggung (kewibawaan pemimpin), hingga Kelana (hawa nafsu manusia yang harus dikendalikan).",
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culture::updateOrCreate(
            ['slug' => 'keraton-kasepuhan'],
            [
                'category_id' => $historyCategory->id,
                'title' => 'Keraton Kasepuhan',
                'excerpt' => 'Ruang sejarah tertua yang merekam perjalanan panjang peradaban Cirebon.',
                'description' => "Pengertian: Keraton Kasepuhan (dahulu bernama Dalem Agung Pakungwati) merupakan keraton tertua di Cirebon yang didirikan pada tahun 1447 M oleh Pangeran Cakrabuana.\n\nNilai Budaya: Kompleks keraton ini menjadi pusat pelestarian adat, arsitektur akulturasi Jawa-Hindu-Islam-Tionghoa, serta Museum Pusaka yang menyimpan Kereta Singa Barong dan berbagai peninggalan Sunan Gunung Jati.",
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );

        Destination::updateOrCreate(
            ['slug' => 'keraton-kasepuhan'],
            [
                'category_id' => $destinationCategory->id,
                'title' => 'Keraton Kasepuhan',
                'excerpt' => 'Menelusuri halaman, Siti Inggil, dan museum pusaka bersejarah Cirebon.',
                'description' => "Keraton Kasepuhan merupakan destinasi wisata sejarah utama di Kota Cirebon yang menyimpan jejak peradaban Kasultanan Cirebon sejak abad ke-15.\n\nPengunjung dapat melihat langsung Gapura Adi, Siti Inggil berbahan bata merah klasik, Bangsal Prabayaksa, serta Museum Pusaka Keraton yang memamerkan Kereta Singa Barong, gamelan sekaten, hingga keramik kuno Dinasti Ming.",
                'region' => 'Kota Cirebon',
                'address' => 'Jl. Kasepuhan No. 43, Lemahwungkuk, Kota Cirebon',
                'latitude' => -6.7261,
                'longitude' => 108.5709,
                'facilities' => 'Area informasi wisata, pemandu sejarah keraton, museum pusaka, area parkir, dan musala.',
                'ticket_info' => 'Tiket masuk kawasan & museum tersedia di loket resmi keraton.',
                'opening_hours' => 'Setiap hari, pukul 08.00 – 17.00 WIB',
                'status' => 'published',
            ],
        );
        Destination::updateOrCreate(
            ['slug' => 'masjid-agung-sang-cipta-rasa'],
            [
                'category_id' => $religiousCategory->id,
                'title' => 'Masjid Agung Sang Cipta Rasa',
                'excerpt' => 'Ruang ibadah bersejarah abad ke-15 dengan arsitektur akulturasi dan tradisi adzan pitu.',
                'description' => "Masjid Agung Sang Cipta Rasa adalah salah satu masjid tertua di Jawa Barat yang dibangun sekitar tahun 1480 M atas prakarsa Sunan Gunung Jati dan dipimpin arsitek Sunan Kalijaga beserta Raden Sepat.\n\nKeunikan destinasi ini terletak pada atap limas tumpang tanpa kubah, sembilan pintu kecil yang melambangkan Wali Songo, Saka Tatal, serta tradisi Adzan Pitu (tujuh muadzin secara bersamaan) setiap salat Jumat.",
                'region' => 'Kota Cirebon',
                'address' => 'Kompleks Alun-Alun Kasepuhan, Lemahwungkuk, Kota Cirebon',
                'latitude' => -6.7254,
                'longitude' => 108.5703,
                'facilities' => 'Tempat wudhu bersejarah, ruang salat utama, area serambi, dan area parkir kawasan keraton.',
                'ticket_info' => 'Gratis (terbuka bagi peziarah dan wisatawan berbusana sopan)',
                'opening_hours' => 'Terbuka setiap hari mengikuti waktu ibadah',
                'status' => 'published',
            ],
        );
        Destination::updateOrCreate(
            ['slug' => 'pesisir-cirebon'],
            [
                'category_id' => $destinationCategory->id,
                'title' => 'Pesisir Cirebon',
                'excerpt' => 'Menikmati suasana laut utara, sejarah pelabuhan tua, dan langit senja Cirebon.',
                'description' => "Kawasan pesisir Cirebon menghadirkan suasana terbuka di tepi Laut Jawa yang sarat jejak sejarah pelabuhan niaga kuno Muara Jati.\n\nPengunjung dapat menikmati panorama matahari terbit maupun senja, menyaksikan aktivitas perahu nelayan tradisional, serta mencicipi olahan hasil laut segar di kawasan pesisir kota.",
                'region' => 'Kota Cirebon',
                'address' => 'Kawasan Pesisir & Pantai Kejawanan, Kota Cirebon',
                'latitude' => -6.7376,
                'longitude' => 108.5844,
                'facilities' => 'Area pejalan kaki tepi pantai, dermaga wisata perahu, sentra kuliner laut, dan area parkir.',
                'ticket_info' => 'Retribusi masuk kawasan pantai berlaku sesuai ketentuan pengelola.',
                'opening_hours' => 'Setiap hari, pukul 06.00 – 18.00 WIB',
                'status' => 'published',
            ],
        );

        Culinary::updateOrCreate(
            ['slug' => 'empal-gentong'],
            [
                'category_id' => $culinaryCategory->id,
                'title' => 'Empal Gentong',
                'excerpt' => 'Hidangan daging berkuah santan rempah yang dimasak dalam gentong tanah liat.',
                'description' => "Pengertian: Empal Gentong adalah kuliner ikonik Cirebon yang sekilas mirip gulai, namun dimasak perlahan menggunakan gentong (periuk) tanah liat di atas tungku kayu bakar pohon asam sehingga menghasilkan aroma smokey yang khas.\n\nPenyajian: Disajikan panas bersama potongan daging atau jeroan sapi yang empuk, taburan kucai segar, sambal cabai kering giling, dan pendamping lontong atau nasi putih.",
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culinary::updateOrCreate(
            ['slug' => 'nasi-jamblang'],
            [
                'category_id' => $culinaryCategory->id,
                'title' => 'Nasi Jamblang',
                'excerpt' => 'Nasi pulen berbungkus daun jati dengan puluhan pilihan lauk pauk khas Cirebon.',
                'description' => "Pengertian: Nasi Jamblang (Sega Jamblang) berasal dari Desa Jamblang, Kabupaten Cirebon. Ciri khas utamanya adalah penggunaan daun jati sebagai alas dan pembungkus nasi yang membuat nasi tetap pulen dan harum.\n\nLauk Khas: Pengunjung bebas memilih ragam lauk secara prasmanan, seperti sambal goreng irisan cabai merah, cumi masak hitam (blakutak), sate kentang, semur tahu, hingga perkedel dan paru goreng.",
                'region' => 'Kota Cirebon',
                'status' => 'published',
            ],
        );
        Culinary::updateOrCreate(
            ['slug' => 'tahu-gejrot'],
            [
                'category_id' => $culinaryCategory->id,
                'title' => 'Tahu Gejrot',
                'excerpt' => 'Jajanan tahu sumedang potong dengan siraman kuah gula merah, asam jawa, bawang, dan cabai.',
                'description' => "Pengertian: Tahu Gejrot adalah kudapan kaki lima legendaris asal Kecamatan Ciledug dan Jatiseeng, Kabupaten Cirebon. Nama 'gejrot' diambil dari bunyi kocokan botol kuah gula aren yang dituangkan di atas piring tanah liat kecil.\n\nCita Rasa: Memadukan potongan tahu pong yang kenyal dengan ulekan kasar bawang merah, bawang putih, dan cabai rawit, lalu disiram kuah manis-asam-gurih yang menyegarkan.",
                'region' => 'Kabupaten Cirebon',
                'status' => 'published',
            ],
        );

        Article::updateOrCreate(
            ['slug' => 'merawat-cerita-lokal'],
            [
                'title' => 'Merawat Cerita Lokal Lewat Generasi Baru',
                'excerpt' => 'Cerita budaya akan terus hidup ketika generasi baru ikut mengenal, memahami, dan merawat tradisinya.',
                'content' => "Jelajah Cirebon membuka ruang bagi masyarakat, pelajar, dan wisatawan untuk mengenal dan merawat cerita lokal melalui informasi yang mudah diakses.\n\nBerbagai komunitas seni tari topeng, sanggar batik Megamendung, hingga pegiat sejarah keraton kini aktif berkolaborasi dengan anak muda untuk mendokumentasikan warisan leluhur dalam format digital yang segar tanpa meninggalkan nilai pakemnya.",
                'status' => 'published',
                'published_at' => now(),
            ],
        );
        Article::updateOrCreate(
            ['slug' => 'tiga-alasan-perjalanan'],
            [
                'title' => 'Tiga Alasan Memulai Perjalanan dari Kota Cirebon',
                'excerpt' => 'Rangkaian pengalaman autentik untuk mengenal Cirebon dari pusat sejarah, arsitektur, dan keramahan warganya.',
                'content' => "Perjalanan mengenal Cirebon dapat dimulai dari ruang sejarah, kuliner, dan kehidupan masyarakat pesisirnya.\n\nPertama, jejak akulturasi budaya di Keraton Kasepuhan dan Taman Sari Gua Sunyaragi memperlihatkan perpaduan arsitektur Jawa, Sunda, Tiongkok, dan Islam. Kedua, sentra kerajinan seperti Kampung Batik Trusmi menawarkan pengalaman melihat langsung proses membatik motif ikonik. Ketiga, sajian khas seperti Empal Gentong dan Nasi Jamblang melengkapi perjalanan dengan rasa yang sulit dilupakan.",
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
        );
        Article::updateOrCreate(
            ['slug' => 'rasa-yang-diwariskan'],
            [
                'title' => 'Rasa yang Diwariskan di Meja Makan Cirebon',
                'excerpt' => 'Membaca memori keluarga, tradisi pesisir, dan identitas daerah melalui racikan kuliner khas Cirebon.',
                'content' => "Kuliner khas Cirebon menyimpan cerita keluarga, kebiasaan masyarakat pesisir, dan identitas daerah yang diwariskan lintas generasi.\n\nDari aroma daun jati yang membungkus Nasi Jamblang, proses memasak Empal Gentong di atas kayu bakar asam dalam kuali tanah liat, hingga kesegaran kuah asam manis Tahu Gejrot—setiap hidangan membawa kisah pertemuan budaya yang hangat di setiap suapan.",
                'status' => 'published',
                'published_at' => now()->subWeek(),
            ],
        );

        Event::updateOrCreate(
            ['slug' => 'tradisi-panjang-jimat-keraton-cirebon'],
            [
                'title' => 'Tradisi Panjang Jimat (Pelal) Keraton Cirebon',
                'description' => "Pengertian: Tradisi Panjang Jimat (sering disebut Pelal) adalah upacara adat puncak peringatan Maulid Nabi Muhammad SAW di keraton-keraton Cirebon. Kata 'Panjang' merujuk pada piring pusaka berukuran besar peninggalan para wali, sedangkan 'Jimat' merupakan akronim filosofis dari 'Siji kang Dirumat' (satu hal yang dipelihara), yakni kalimat syahadat dan ketauhidan.\n\nRangkaian Acara: Pada malam 12 Rabiul Awal, prosesi dimulai dengan arak-arakan benda pusaka, nasi jimat, lilin damar, serta air mawar dari Bangsal Jinem menuju Langgar Alit dan Masjid Agung Sang Cipta Rasa diiringi lantunan shalawat nabi dan pengawalan abdi dalem.",
                'region' => 'Kota Cirebon',
                'location' => 'Keraton Kasepuhan, Kanoman & Kacirebonan',
                'event_date' => now()->addDays(10)->setTime(20, 0),
                'status' => 'published',
            ],
        );
        Event::updateOrCreate(
            ['slug' => 'pesta-laut-nadran-pesisir-cirebon'],
            [
                'title' => 'Pesta Laut Nadran Nelayan Pesisir Cirebon',
                'description' => "Pengertian: Nadran berasal dari kata 'nadzar' atau ungkapan syukur masyarakat nelayan pesisir utara Cirebon kepada Tuhan Yang Maha Esa atas keselamatan saat melaut dan limpahan hasil tangkapan ikan.\n\nRangkaian Acara: Acara diramaikan dengan arak-arakan perahu hias, larung sesaji hasil bumi ke laut lepas, pagelaran wayang kulit semalam suntuk, serta bazar kuliner hasil laut khas pesisir Cirebon.",
                'region' => 'Kabupaten Cirebon',
                'location' => 'Pesisir Bondet & Pelabuhan Muara Jati',
                'event_date' => now()->addDays(20)->setTime(8, 0),
                'status' => 'published',
            ],
        );
        Event::updateOrCreate(
            ['slug' => 'festival-budaya-dan-ruang-kreatif'],
            [
                'title' => 'Festival Budaya dan Ruang Kreatif Cirebon',
                'description' => "Pengertian: Festival tahunan yang mempertemukan seniman tradisi Cirebon dengan pelaku ekonomi kreatif muda dalam satu panggung kolaborasi budaya.\n\nRangkaian Acara: Menampilkan pementasan Tari Topeng Lima Watak (Panji, Samba, Rumyang, Tumenggung, Kelana), pameran lukis kaca Cirebonan, lokakarya Batik Mega Mendung, serta bazar kriya dan kuliner lokal.",
                'region' => 'Kota Cirebon',
                'location' => 'Alun-alun Sangkala Buana & Gua Sunyaragi',
                'event_date' => now()->addMonth()->setTime(15, 30),
                'status' => 'published',
            ],
        );
        Event::updateOrCreate(
            ['slug' => 'menyusuri-sejarah-pusat-kota'],
            [
                'title' => 'Jelajah Sejarah & Arsitektur Pusat Kota Cirebon',
                'description' => "Pengertian: Program wisata edukasi berjalan kaki (walking tour) untuk mengenali bangunan cagar budaya, kawasan pelabuhan tua, dan jejak akulturasi di pusat Kota Cirebon.\n\nRangkaian Acara: Peserta diajak menyusuri kawasan Kota Tua Cirebon, Masjid Merah Panjunan, Gedung British American Tobacco (BAT), hingga Pelabuhan Muara Jati bersama pemandu sejarah lokal.",
                'region' => 'Kota Cirebon',
                'location' => 'Kawasan Kota Tua & Pusat Kota Cirebon',
                'event_date' => now()->addWeeks(2)->setTime(7, 30),
                'status' => 'published',
            ],
        );
    }
}
