<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Culinary;
use App\Models\Culture;
use App\Models\Destination;
use App\Models\Event;
use Illuminate\Database\Seeder;

class LocalWebpContentSeeder extends Seeder
{
    /**
     * Seed local WebP destinations and culinary items without Unsplash URLs.
     */
    public function run(): void
    {
        // Remove any records using unsplash.com or null images from old seeders
        Destination::where('image', 'like', '%unsplash.com%')->orWhereNull('image')->delete();
        Culinary::where('image', 'like', '%unsplash.com%')->orWhereNull('image')->delete();
        Culture::where('image', 'like', '%unsplash.com%')->delete();
        Article::where('image', 'like', '%unsplash.com%')->delete();
        Event::where('image', 'like', '%unsplash.com%')->delete();

        // Assign matching local WebP images to cultures, events, and articles
        Culture::where('slug', 'batik-mega-mendung')->update(['image' => '/images/smallbatik.webp']);
        Culture::where('slug', 'tari-topeng-cirebon')->update(['image' => '/images/tari-topeng-cirebon.webp']);
        Culture::where('slug', 'keraton-kasepuhan')->update(['image' => '/images/hero3.webp']);
        Culture::whereNull('image')->update(['image' => '/images/tari-topeng-cirebon.webp']);
        Event::whereNull('image')->update(['image' => '/images/hero2.webp']);
        Article::whereNull('image')->update(['image' => '/images/hero1.webp']);

        $catAlam = Category::firstOrCreate(['slug' => 'wisata-alam'], ['name' => 'Wisata Alam', 'type' => 'destination']);
        $catKeluarga = Category::firstOrCreate(['slug' => 'wisata-keluarga'], ['name' => 'Wisata Keluarga', 'type' => 'destination']);
        $catSejarah = Category::firstOrCreate(['slug' => 'wisata-sejarah'], ['name' => 'Wisata Sejarah', 'type' => 'destination']);
        $catReligi = Category::firstOrCreate(['slug' => 'wisata-religi'],['name' => 'Wisata Religi', 'type' => 'destination']);
        $catKuliner = Category::firstOrCreate(['slug' => 'kuliner-khas'], ['name' => 'Kuliner Khas', 'type' => 'culinary']);
        $catKesenian = Category::firstOrCreate(['slug' => 'kesenian'], ['name' => 'kesenian', 'type' => 'culture']);
        $catSejarahBudaya = Category::firstOrCreate(['slug' => 'sejarah'], ['name' => 'sejarah', 'type' => 'culture']);

        $destinations = [
            [
                'title' => 'Keraton Kasepuhan Cirebon',
                'slug' => 'keraton-kasepuhan-cirebon',
                'category_id' => $catSejarah->id,
                'region' => 'Kota Cirebon',
                'address' => 'Jl. Kasepuhan No.43, Kesepuhan, Kec. Lemahwungkuk, Kota Cirebon, Jawa Barat 45114',
                'latitude' => -6.7261,
                'longitude' => 108.5709,
                'opening_hours' => 'Setiap hari, 08.00 - 17.00 WIB',
                'ticket_info' => 'Rp 15.000 - Rp 20.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Mushola, Museum Pusaka, Pemandu Wisata',
                'image' => '/images/hero3.webp',
                'excerpt' => 'Keraton tertua di Cirebon yang menjadi pusat sejarah dan budaya Kesultanan Cirebon sejak abad ke-15.',
                'description' => 'Keraton Kasepuhan adalah keraton termegah dan paling terawat di Cirebon. Di dalamnya terdapat Museum Pusaka yang menyimpan Kereta Singa Barong, serta arsitektur perpaduan budaya Sunda, Jawa, Islam, Tionghoa, dan Eropa.',
            ],
            [
                'title' => 'Taman Sari Gua Sunyaragi',
                'slug' => 'taman-sari-gua-sunyaragi',
                'category_id' => $catSejarah->id,
                'region' => 'Kota Cirebon',
                'address' => 'Sunyaragi, Kec. Kesambi, Kota Cirebon, Jawa Barat 45132',
                'latitude' => -6.7372,
                'longitude' => 108.5453,
                'opening_hours' => 'Setiap hari, 08.00 - 17.00 WIB',
                'ticket_info' => 'Rp 15.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Mushola, Taman, Warung Wisata',
                'image' => '/images/gua-sunyaragi.webp',
                'excerpt' => 'Situs cagar budaya berupa taman air dan gua batu karang peninggalan Kesultanan Cirebon.',
                'description' => 'Gua Sunyaragi adalah kompleks bangunan batu karang unik yang dulunya digunakan sebagai tempat beristirahat dan bermeditasi para sultan Cirebon beserta keluarganya.',
            ],
            [
                'title' => 'Pantai Kejawanan Cirebon',
                'slug' => 'pantai-kejawanan-cirebon',
                'category_id' => $catKeluarga->id,
                'region' => 'Kota Cirebon',
                'address' => 'Jl. Kalijaga, Pegambiran, Kec. Lemahwungkuk, Kota Cirebon, Jawa Barat 45113',
                'latitude' => -6.7395145,
                'longitude' => 108.5638513,
                'opening_hours' => 'Setiap hari, 06.00 - 18.00 WIB',
                'ticket_info' => 'Rp 10.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Mushola, Perahu Wisata, Warung Kuliner',
                'image' => '/images/hero1.webp',
                'excerpt' => 'Destinasi wisata pesisir populer di Kota Cirebon dengan pemandangan matahari terbit dan perahu nelayan.',
                'description' => 'Pantai Kejawanan merupakan wisata pesisir andalan Kota Cirebon yang menawarkan suasana pantai landai, wisata perahu nelayan, serta deretan kuliner laut khas pesisir.',
            ],
            [
                'title' => 'Danau Setu Patok',
                'slug' => 'danau-setu-patok',
                'category_id' => $catAlam->id,
                'region' => 'Kabupaten Cirebon',
                'address' => 'Setu Patok, Kec. Mundu, Kabupaten Cirebon, Jawa Barat 45173',
                'latitude' => -6.7844,
                'longitude' => 108.5672,
                'opening_hours' => 'Setiap hari, 06.00 - 18.00 WIB',
                'ticket_info' => 'Rp 5.000 - Rp 10.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Warung Wisata, Spot Foto',
                'image' => '/images/destinasi/waduk-darma.webp',
                'excerpt' => 'Danau tenang dengan panorama Gunung Ciremai di kejauhan, cocok untuk bersantai dan menikmati senja.',
                'description' => 'Setu Patok adalah danau buatan di Kecamatan Mundu, Kabupaten Cirebon, yang menawarkan pemandangan air tenang berlatar perbukitan dan Gunung Ciremai.',
            ],
            [
                'title' => 'Wisata Kura-Kura Belawa',
                'slug' => 'wisata-kura-kura-belawa',
                'category_id' => $catKeluarga->id,
                'region' => 'Kabupaten Cirebon',
                'address' => 'Desa Belawa, Kec. Lemahabang, Kabupaten Cirebon, Jawa Barat 45183',
                'latitude' => -6.8431,
                'longitude' => 108.6058,
                'opening_hours' => 'Setiap hari, 08.00 - 17.00 WIB',
                'ticket_info' => 'Rp 10.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Mushola, Kolam Konservasi, Gazebo',
                'image' => '/images/destinasi/kura-kura-belawa.webp',
                'excerpt' => 'Pusat konservasi kura-kura langka bercangkang lunak (Amyda cartilaginea) yang hanya ada di Belawa.',
                'description' => 'Objek wisata edukasi dan konservasi kura-kura belawa yang memiliki keunikan punggung cekung dan menjadi satwa dilindungi kebanggaan Kabupaten Cirebon.',
            ],
            [
                'title' => 'Taman Doa Regina Rosari',
                'slug' => 'taman-doa-regina-rosari',
                'category_id' => $catReligi->id,
                'region' => 'Kota Cirebon',
                'address' => 'Gereja Katolik Bunda Maria Cirebon, Kecapi, Kec. Harjamukti, Kota Cirebon, Jawa Barat 45142',
                'latitude' => -6.7385994,
                'longitude' => 108.5604379,
                'opening_hours' => '24 Jam',
                'ticket_info' => 'Gratis',
                'facilities' => 'Gua Maria Ratu Rosario, Jalur Jalan Salib, Kapel Adorasi Ekaristi Abadi, Kolumbarium & Pieta, Taman Budaya Hati Yang Tersuci, Parkir, Pendopo, Toilet',
                'image' => '/images/destinasi/monumen-salib.webp',
                'excerpt' => 'Destinasi ziarah dan wisata rohani Katolik yang asri di dalam kompleks Gereja Bunda Maria, Kota Cirebon.',
                'description' => 'Taman Doa Regina Rosari merupakan oase spiritual Katolik dengan suasana hening dan sejuk, dilengkapi Gua Maria Ratu Rosario, jalur Jalan Salib 14 perhentian, serta Ruang Adorasi Abadi 24 jam.',
            ],
            [
                'title' => 'Panorama Malam Bukit Gronggong',
                'slug' => 'panorama-malam-bukit-gronggong',
                'category_id' => $catKeluarga->id,
                'region' => 'Kabupaten Cirebon',
                'address' => 'Jl. Raya Cirebon - Kuningan, Patapan, Kec. Beber, Kabupaten Cirebon',
                'latitude' => -6.8150,
                'longitude' => 108.5175,
                'opening_hours' => 'Setiap hari, 16.00 - 23.00 WIB',
                'ticket_info' => 'Gratis (Minimal order kafe)',
                'facilities' => 'Area Parkir, Toilet, Kafe & Restoran, Live Music',
                'image' => '/images/destinasi/pemandangan-malam.webp',
                'excerpt' => 'Wisata malam populer untuk melihat gemerlap lampu Kota Cirebon dari atas bukit.',
                'description' => 'Menjelang malam, kawasan Bukit Gronggong menyuguhkan pemandangan city light Kota Cirebon yang romantis dan sejuk.',
            ],
            [
                'title' => 'Taman Wisata Batu Lawang',
                'slug' => 'taman-wisata-batu-lawang',
                'category_id' => $catAlam->id,
                'region' => 'Kabupaten Cirebon',
                'address' => 'Cupang, Kec. Gempol, Kabupaten Cirebon, Jawa Barat 45161',
                'latitude' => -6.7169,
                'longitude' => 108.3964,
                'opening_hours' => 'Setiap hari, 07.00 - 17.00 WIB',
                'ticket_info' => 'Rp 10.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Mushola, Jalur Trekking, Spot Foto',
                'image' => '/images/destinasi/taman-batu-lawang.webp',
                'excerpt' => 'Tebing batu alam megah dengan panorama perbukitan dan wahana foto di kawasan Gempol.',
                'description' => 'Taman Wisata Batu Lawang menghadirkan formasi tebing batu kapur alami yang eksotis, dilengkapi gardu pandang dan jalur trekking ringan.',
            ],
            [
                'title' => 'Talaga Langit',
                'slug' => 'talaga-langit',
                'category_id' => $catKeluarga->id,
                'region' => 'Kabupaten Cirebon',
                'address' => 'Pahing, Sinarrancang, Kec. Mundu, Kabupaten Cirebon, Jawa Barat 45173',
                'latitude' => -6.7984511,
                'longitude' => 108.5701848,
                'opening_hours' => 'Setiap hari, 07.00 - 17.00 WIB',
                'ticket_info' => 'Rp 15.000 / orang (Weekdays) Rp 20.000 / orang (Weekend)',
                'facilities' => 'Area Parkir, Toilet, Mushola, Kolam Renang, Wahana, Spot Foto, Penginapan, Restoran',
                'image' => '/images/destinasi/danau-setu-patok.webp',
                'excerpt' => 'Wisata perbukitan sejuk dengan kolam renang di atas ketinggian, jembatan kaca, dan spot foto panorama Cirebon.',
                'description' => 'Talaga Langit menjadi destinasi favorit keluarga di kawasan Mundu, Cirebon untuk berenang di kolam dengan pemandangan alam, berfoto di berbagai spot unik, hingga menginap di area glamping.',
            ],
            [
                'title' => 'Cirebon Waterland Ade Irma Suryani',
                'slug' => 'cirebon-waterland-ade-irma-suryani',
                'category_id' => $catKeluarga->id,
                'region' => 'Kota Cirebon',
                'address' => 'Jl. Yos Sudarso No.1, Lemahwungkuk, Kec. Lemahwungkuk, Kota Cirebon 45111',
                'latitude' => -6.7147,
                'longitude' => 108.5731,
                'opening_hours' => 'Setiap hari, 08.00 - 21.00 WIB',
                'ticket_info' => 'Rp 25.000 - Rp 40.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Mushola, Kolam Renang, Restoran Apung, Penginapan',
                'image' => '/images/destinasi/waterpark-cirebon.webp',
                'excerpt' => 'Taman rekreasi air tepi pantai di Kota Cirebon lengkap dengan restoran apung dan cottage.',
                'description' => 'Cirebon Waterland adalah destinasi wisata keluarga di pesisir Kota Cirebon yang memadukan wahana air, dermaga tepi laut, dan restoran berbentuk perahu.',
            ],
            [
                'title' => 'Wisata Kera Plangon',
                'slug' => 'wisata-kera-plangon',
                'category_id' => $catSejarah->id,
                'region' => 'Kabupaten Cirebon',
                'address' => 'Babakan, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611',
                'latitude' => -6.7747,
                'longitude' => 108.4736,
                'opening_hours' => 'Setiap hari, 07.00 - 17.00 WIB',
                'ticket_info' => 'Rp 5.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Mushola, Jalur Tangga Batu',
                'image' => '/images/destinasi/wisata-kera.webp',
                'excerpt' => 'Hutan wisata dan situs ziarah di Sumber yang dihuni ratusan kera ekor panjang.',
                'description' => 'Bukit Plangon adalah kawasan hutan lindung sekaligus situs sejarah petilasan Pangeran Panjunan dan Pangeran Kejaksan yang asri.',
            ],
            [
                'title' => 'Wisata Mangrove Kasih Mundu',
                'slug' => 'wisata-mangrove-kasih-mundu',
                'category_id' => $catAlam->id,
                'region' => 'Kabupaten Cirebon',
                'address' => 'Pesisir Mundu, Kec. Mundu, Kabupaten Cirebon, Jawa Barat',
                'latitude' => -6.7592,
                'longitude' => 108.5914,
                'opening_hours' => 'Setiap hari, 07.00 - 17.30 WIB',
                'ticket_info' => 'Rp 10.000 / orang',
                'facilities' => 'Area Parkir, Toilet, Jembatan Kayu, Spot Foto',
                'image' => '/images/destinasi/wisata-mangrove.webp',
                'excerpt' => 'Ekowisata hutan bakau pesisir Cirebon dengan jembatan kayu yang instagramable.',
                'description' => 'Wisata Mangrove di pesisir Cirebon menghadirkan jalur jembatan kayu di tengah rimbunnya pohon bakau sebagai sarana edukasi dan rekreasi alam.',
            ],
        ];

        foreach ($destinations as $d) {
            Destination::updateOrCreate(['slug' => $d['slug']], array_merge($d, ['status' => 'published']));
        }

        $culinaries = [
            [
                'title' => 'Docang Khas Cirebon',
                'slug' => 'docang-khas-cirebon',
                'category_id' => $catKuliner->id,
                'region' => 'Kota Cirebon',
                'opening_hours' => 'Setiap hari, 06.00 - 11.00 WIB',
                'price_range' => 'Rp 10.000 - Rp 15.000 / porsi',
                'facilities' => 'Area Parkir, Pesan Bawa Pulang, Tempat Duduk',
                'image' => '/images/kuliner/docang-cirebon.webp',
                'excerpt' => 'Menu sarapan khas Cirebon berisi lontong, daun singkong, tauge, kerupuk, dan kuah dage oncom gurih.',
                'description' => 'Docang adalah kuliner tradisional Cirebon yang biasa disantap pagi hari, memadukan lontong, sayuran rebus, parutan kelapa, kerupuk, dan siraman kuah dage yang hangat.',
            ],
            [
                'title' => 'Empal Gentong Cirebon',
                'slug' => 'empal-gentong-cirebon',
                'category_id' => $catKuliner->id,
                'region' => 'Kabupaten Cirebon',
                'opening_hours' => 'Setiap hari, 08.00 - 21.00 WIB',
                'price_range' => 'Rp 23.000 - Rp 35.000 / porsi',
                'facilities' => 'Area Parkir, Toilet, Mushola, Meja Makan Keluarga',
                'image' => '/images/kuliner/empal-gentong-cirebon.webp',
                'excerpt' => 'Sup daging sapi bersantan kaya rempah yang dimasak di dalam gentong tanah liat dengan kayu bakar.',
                'description' => 'Empal Gentong merupakan ikon kuliner Cirebon dengan kuah santan kuning gurih, potongan daging empuk, taburan kucai, dan sambal cabai kering.',
            ],
            [
                'title' => 'Mie Koclok Cirebon',
                'slug' => 'mie-koclok-cirebon',
                'category_id' => $catKuliner->id,
                'region' => 'Kota Cirebon',
                'opening_hours' => 'Setiap hari, 10.00 - 21.00 WIB',
                'price_range' => 'Rp 15.000 - Rp 22.000 / porsi',
                'facilities' => 'Area Parkir, Tempat Duduk, Pesan Bawa Pulang',
                'image' => '/images/kuliner/mie-koclok-cirebon.webp',
                'excerpt' => 'Mie kuning tebal dengan kuah santan kaldu ayam kental, suwiran ayam, telur rebus, dan tauge.',
                'description' => 'Mie Koclok Cirebon terkenal dengan kuah putih kentalnya yang gurih dari kaldu ayam dan santan, disajikan hangat bersama kol, tauge, dan bawang goreng.',
            ],
            [
                'title' => 'Nasi Jamblang Cirebon',
                'slug' => 'nasi-jamblang-cirebon',
                'category_id' => $catKuliner->id,
                'region' => 'Kota Cirebon',
                'opening_hours' => 'Setiap hari, 07.00 - 22.00 WIB',
                'price_range' => 'Rp 15.000 - Rp 35.000 / porsi',
                'facilities' => 'Area Parkir, Toilet, Mushola, Meja Makan Luas',
                'image' => '/images/kuliner/nasi-jamblang-cirebon.webp',
                'excerpt' => 'Nasi pulen berbungkus daun jati dengan puluhan pilihan lauk prasmanan khas Cirebon.',
                'description' => 'Nasi Jamblang adalah kuliner legendaris asal Desa Jamblang yang disajikan di atas daun jati bersama lauk khas seperti sambal goreng, sate kentang, paru, dan balakutak.',
            ],
            [
                'title' => 'Nasi Lengko Cirebon',
                'slug' => 'nasi-lengko-cirebon',
                'category_id' => $catKuliner->id,
                'region' => 'Kota Cirebon',
                'opening_hours' => 'Setiap hari, 08.00 - 20.00 WIB',
                'price_range' => 'Rp 12.000 - Rp 18.000 / porsi',
                'facilities' => 'Area Parkir, Tempat Duduk, Pesan Bawa Pulang',
                'image' => '/images/kuliner/nasi-lengko-cirebon.webp',
                'excerpt' => 'Hidangan sehat nasi hangat dengan tempe, tahu, tauge, mentimun, daun kucai, dan bumbu kacang.',
                'description' => 'Nasi Lengko atau sega lengko adalah sajian sederhana namun kaya rasa yang memadukan sayuran segar, tahu-tempe goreng, siraman bumbu kacang, dan kecap manis.',
            ],
            [
                'title' => 'Sate Kalong Cirebon',
                'slug' => 'sate-kalong-cirebon',
                'category_id' => $catKuliner->id,
                'region' => 'Kota Cirebon',
                'opening_hours' => 'Setiap hari, 17.00 - 23.00 WIB',
                'price_range' => 'Rp 20.000 - Rp 30.000 / porsi',
                'facilities' => 'Area Parkir, Tempat Duduk, Pesan Bawa Pulang',
                'image' => '/images/kuliner/sate-kalong-cirebon.webp',
                'excerpt' => 'Sate daging kerbau bercita rasa manis gurih yang dijajakan pada malam hari.',
                'description' => 'Meski bernama Sate Kalong, sate ini terbuat dari daging kerbau yang ditumbuk halus dan dibumbui manis gurih, dinamai kalong karena biasa dijual mulai petang hingga malam.',
            ],
            [
                'title' => 'Tahu Gejrot Pedas Cirebon',
                'slug' => 'tahu-gejrot-pedas-cirebon',
                'category_id' => $catKuliner->id,
                'region' => 'Kota Cirebon',
                'opening_hours' => 'Setiap hari, 09.00 - 21.00 WIB',
                'price_range' => 'Rp 10.000 - Rp 15.000 / porsi',
                'facilities' => 'Pesan Bawa Pulang, Tempat Duduk',
                'image' => '/images/kuliner/tahu-gejrot-pedas.webp',
                'excerpt' => 'Tahu pong goreng dengan kuah gula merah asam jawa dan ulekan cabai rawit segar.',
                'description' => 'Tahu Gejrot Pedas menyajikan sensasi segar, manis, asam, dan pedas dari ulekan bawang merah dan cabai rawit yang disiram kuah khas Cirebon.',
            ],
        ];

        foreach ($culinaries as $c) {
            Culinary::updateOrCreate(['slug' => $c['slug']], array_merge($c, ['status' => 'published']));
        }

        $cultures = [
            [
                'title' => 'Upacara Adat Nadran',
                'slug' => 'upacara-adat-nadran',
                'category_id' => $catSejarahBudaya->id,
                'region' => 'Kabupaten Cirebon',
                'image' => '/images/budaya/nadran.webp',
                'excerpt' => 'Tradisi pesta laut masyarakat pesisir Cirebon sebagai ungkapan rasa syukur atas melimpahnya hasil tangkapan ikan.',
                'description' => 'Nadran merupakan upacara adat masyarakat nelayan di pesisir utara Jawa, khususnya Cirebon. Prosesi utamanya berupa pelarungan sesaji ke tengah laut dengan perahu yang dihias meriah, diiringi arak-arakan seni tradisional seperti burok, barongsai, dan tarling.',
            ],
            [
                'title' => 'Kesenian Sintren Cirebon',
                'slug' => 'kesenian-sintren-cirebon',
                'category_id' => $catKesenian->id,
                'region' => 'Kabupaten Cirebon',
                'image' => '/images/budaya/sintren.webp',
                'excerpt' => 'Tarian tradisional bernuansa mistis di mana penari masuk ke dalam kurungan ayam dengan tangan terikat dan keluar sudah berbusana lengkap.',
                'description' => 'Sintren adalah seni tari rakyat pesisir Cirebon yang sarat unsur magis dan spiritual. Penari utama yang masih suci diikat lalu dimasukkan ke dalam kurungan bersama busana dan kacamata hitam, kemudian diiringi tembang dan asap kemenyan hingga menari dalam kondisi tidak sadar.',
            ],
            [
                'title' => 'Batik Mega Mendung Trusmi',
                'slug' => 'batik-mega-mendung-trusmi',
                'category_id' => $catSejarahBudaya->id,
                'region' => 'Kabupaten Cirebon',
                'image' => '/images/budaya/trusmi.webp',
                'excerpt' => 'Mahakarya wastra khas Desa Trusmi dengan motif awan bergradasi tujuh warna yang melambangkan ketenangan dan kesabaran.',
                'description' => 'Batik Trusmi, terutama motif ikonik Mega Mendung, merupakan warisan budaya Cirebon hasil akulturasi budaya lokal dan Tionghoa. Motif awan dengan gradasi warna tegas ini melambangkan sifat pemimpin yang mengayomi serta keteduhan hati manusia.',
            ],
            [
                'title' => 'Tari Topeng Cirebon',
                'slug' => 'tari-topeng-cirebon',
                'category_id' => $catKesenian->id,
                'region' => 'Kota Cirebon',
                'image' => '/images/budaya/topeng.webp',
                'excerpt' => 'Seni pertunjukan klasik warisan Sunan Gunung Jati yang menggambarkan fase kehidupan dan karakter manusia melalui lima jenis topeng.',
                'description' => 'Tari Topeng Cirebon adalah kesenian tari klasik yang berkembang sejak masa Kesultanan Cirebon sebagai media dakwah dan tontonan keraton. Pertunjukan ini menampilkan lima watak utama (Panca Wanda), yaitu Panji, Samba, Rumyang, Tumenggung, dan Kelana.',
            ],
        ];

        foreach ($cultures as $culture) {
            Culture::updateOrCreate(['slug' => $culture['slug']], array_merge($culture, ['status' => 'published']));
        }

        $events = [
            [
                'title' => 'Arak-arakan Nadran Gunungjati',
                'slug' => 'nadran-2',
                'event_date' => '2026-10-18 07:00:00',
                'region' => 'Kabupaten Cirebon',
                'location' => 'Desa Mertasinga & Muara Sungai Bondet, Kec. Gunungjati',
                'image' => '/images/agenda/nadran-gunungjati.webp',
                'description' => 'Pesta laut tahunan masyarakat nelayan Gunungjati sebagai ungkapan syukur atas hasil tangkapan laut. Acara dimeriahkan dengan arak-arakan replika perahu, kesenian tradisional burok, tari topeng, hingga prosesi pelarungan sesaji ke tengah laut.',
            ],
            [
                'title' => 'Memayu Ki Gede Megu (Ganti Atap Bale Mangu Masjid Keramat)',
                'slug' => 'memayu',
                'event_date' => '2026-11-15 08:00:00',
                'region' => 'Kabupaten Cirebon',
                'location' => 'Masjid Keramat Ki Gede Megu, Megu Gede, Kec. Weru',
                'image' => '/images/agenda/memayu-megu.webp',
                'description' => 'Tradisi sakral tahunan masyarakat Desa Megu Gede dalam rangka menyambut musim penghujan melalui prosesi penggantian atap welit (daun rumbia) pada bangunan Bale Mangu Masjid Keramat Ki Gede Megu yang diiringi doa bersama dan kirab budaya.',
            ],
            [
                'title' => 'Cirebon Run 10K',
                'slug' => 'cirebon-run-10k',
                'event_date' => '2026-12-13 05:30:00',
                'region' => 'Kota Cirebon',
                'location' => 'Balai Kota Cirebon, Jl. Siliwangi, Kec. Kejaksan',
                'image' => '/images/agenda/crb-run.webp',
                'description' => 'Ajang lari jalan raya sejauh 10 kilometer melintasi berbagai ikon sejarah dan sudut ikonik Kota Cirebon, mulai dari Balai Kota hingga kawasan Keraton Kasepuhan, lengkap dengan bazar UMKM dan hiburan musik.',
            ],
            [
                'title' => 'Konser Musik Akhir Tahun POSER (Selebrasi Segar Perayaan Akhir Tahun)',
                'slug' => 'konser-musik-akhir-tahun-poser',
                'event_date' => '2026-12-31 19:00:00',
                'region' => 'Kota Cirebon',
                'location' => 'Lapangan Utama / Kawasan Grage City, Kota Cirebon',
                'image' => '/images/agenda/poser.webp',
                'description' => 'Festival musik dan hiburan malam pergantian tahun yang menghadirkan musisi nasional serta talenta lokal Cirebon, dilengkapi festival kuliner, instalasi seni, dan pesta kembang api pergantian tahun.',
            ],
            [
                'title' => 'West Java Journey (WJJ) 2026',
                'slug' => 'west-java-journey-2026',
                'event_date' => '2026-12-20 08:00:00',
                'region' => 'Kota Cirebon',
                'location' => 'Kawasan Kota Tua & Keraton Kasepuhan Cirebon',
                'image' => '/images/agenda/wjj.webp',
                'description' => 'Program eksplorasi pariwisata dan ekonomi kreatif Jawa Barat yang singgah di Cirebon untuk mempromosikan kekayaan sejarah kesultanan, kerajinan batik Trusmi, serta wisata kuliner legendaris kepada wisatawan nusantara dan mancanegara.',
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(['slug' => $event['slug']], array_merge($event, ['status' => 'published']));
        }

        $articles = [
            [
                'title' => 'Sinergi Pariwisata Kabupaten Cirebon',
                'slug' => 'sinergi-pariwisata-kabupaten-cirebon',
                'status' => 'published',
                'published_at' => '2026-11-10 09:00:00',
                'image' => '/images/berita/pariwisata.webp',
                'excerpt' => 'Pemerintah Kabupaten Cirebon memperkuat kolaborasi lintas sektor bersama pelaku usaha wisata, pengelola desa wisata, dan komunitas kreatif untuk meningkatkan daya tarik kunjungan.',
                'content' => "Pemerintah Kabupaten Cirebon terus mendorong penguatan ekosistem pariwisata daerah melalui sinergi antara dinas terkait, pelaku UMKM, pengelola desa wisata, hingga sektor perhotelan dan transportasi.\n\nLangkah kolaboratif ini difokuskan pada peningkatan kualitas layanan destinasi unggulan seperti Batik Trusmi, Taman Wisata Batu Lawang, serta kawasan wisata religi dan alam di wilayah Kabupaten Cirebon. Dengan integrasi promosi digital dan paket wisata terpadu, wisatawan diharapkan mendapatkan pengalaman berwisata yang lebih nyaman dan berkesan.",
            ],
            [
                'title' => 'Penguatan Sanggar Seni Lokal',
                'slug' => 'penguatan-sanggar-seni-lokal',
                'status' => 'published',
                'published_at' => '2026-11-18 10:30:00',
                'image' => '/images/berita/sanggar.webp',
                'excerpt' => 'Program pembinaan dan fasilitasi ruang pentas digelar guna menjaga regenerasi seniman tari topeng, sintren, dan tarling di Cirebon.',
                'content' => "Upaya pelestarian seni tradisi khas Cirebon mendapat angin segar melalui program penguatan sanggar seni lokal. Bantuan fasilitasi sarana latihan, pendampingan manajemen sanggar, serta penyediaan ruang ekspresi rutin diberikan kepada para pegiat seni tradisional.\n\nMelalui keterlibatan generasi muda dalam pelatihan Tari Topeng, Sintren, hingga musik Tarling, diharapkan warisan budaya tak benda Cirebon tetap lestari sekaligus menjadi daya tarik utama wisata budaya.",
            ],
            [
                'title' => 'Festival Pesisiran Kota Cirebon Jadi Agenda Tahunan',
                'slug' => 'festival-pesisiran-kota-cirebon-jadi-agenda-tahunan',
                'status' => 'published',
                'published_at' => '2026-11-25 14:00:00',
                'image' => '/images/berita/pesisir.webp',
                'excerpt' => 'Tingginya antusiasme wisatawan mendorong Festival Pesisiran resmi ditetapkan masuk ke dalam kalender wisata tahunan Kota Cirebon.',
                'content' => "Kesuksesan penyelenggaraan Festival Pesisiran mendorong Pemerintah Kota Cirebon menetapkannya sebagai agenda pariwisata tahunan. Acara yang memadukan kirab budaya bahari, bazar kuliner olahan laut, dan pertunjukan seni rakyat ini terbukti mampu menggerakkan perekonomian masyarakat pesisir.\n\nKe depan, festival ini akan dikemas lebih meriah dengan melibatkan komunitas nelayan, pelaku ekonomi kreatif, serta promosi yang lebih luas untuk menarik wisatawan dari luar daerah.",
            ],
            [
                'title' => '2,67 Juta Turis di Kota Cirebon',
                'slug' => '267-juta-turis-di-kota-cirebon',
                'status' => 'published',
                'published_at' => '2026-12-02 08:30:00',
                'image' => '/images/berita/wisatawan.webp',
                'excerpt' => 'Angka kunjungan wisatawan ke Kota Cirebon tembus 2,67 juta orang, didominasi wisata sejarah keraton, wisata religi, dan kuliner legendaris.',
                'content' => "Sektor pariwisata Kota Cirebon mencatatkan capaian positif dengan total kunjungan mencapai 2,67 juta wisatawan. Lonjakan ini dipicu oleh meningkatnya minat wisatawan terhadap wisata heritage seperti Keraton Kasepuhan dan Gua Sunyaragi, wisata ziarah, serta kekayaan kuliner khas Cirebon.\n\nKemudahan akses transportasi melalui jalur tol Trans Jawa dan kereta api turut menjadi faktor pendorong utama tingginya mobilitas wisatawan akhir pekan maupun musim liburan ke Kota Udang.",
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
