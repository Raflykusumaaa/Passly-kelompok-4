<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['HK Fun Run 10K', 'Olahraga', '2026-12-20', '05.30 WIB', 'Alun-Alun Magelang',
                'Lari pagi mengelilingi pusat kota. Tersedia kategori 5K dan 10K, medali untuk semua finisher.',
                [['name' => 'Fun Run 5K', 'price' => 150000], ['name' => 'Race 10K', 'price' => 200000]]],
            ['Malang bersepeda', 'Olahraga', '2027-01-10', '06.00 WIB', 'Alun-Alun Malang',
                'Gowes santai 25 km dengan pemandangan lereng Merapi. Termasuk snack dan sertifikat.',
                [['name' => 'Umum', 'price' => 120000], ['name' => 'Paket jersey', 'price' => 220000]]],
            ['Pameran Seni Rupa Jogja', 'Pameran', '2026-12-18', '10.00–20.00 WIB', 'Taman Budaya Yogyakarta',
                'Karya lukis, patung, dan instalasi dari 40 seniman muda.',
                [['name' => 'Reguler', 'price' => 35000], ['name' => 'Terusan 3 hari', 'price' => 85000]]],
            ['B2B Tech Asia Expo 2026', 'Pameran', '2027-01-10', '10.00–21.00 WIB', 'Kuningan City Grand Ballroom, Jakarta',
                'Pameran gawai, perangkat pintar, dan startup lokal dengan demo langsung.',
                [['name' => 'Harian', 'price' => 25000], ['name' => 'VIP', 'price' => 90000]]],
            ['Bazar UMKM Akhir Tahun', 'Bazar', '2026-12-27', '09.00–21.00 WIB', 'Lapangan Rindam Diponegoro',
                'Seratus lapak kuliner, fesyen, dan kerajinan dari pelaku UMKM.',
                [['name' => 'Masuk', 'price' => 10000], ['name' => 'Masuk + voucher belanja', 'price' => 50000]]],
            ['Bazar Buku Murah', 'Bazar', '2027-01-15', '10.00–20.00 WIB', 'Jogja Expo Center',
                'Buku baru dan bekas dengan diskon hingga 70%, plus bedah buku setiap sore.',
                [['name' => 'Masuk', 'price' => 5000], ['name' => 'Paket tote bag', 'price' => 45000]]],
            ['Malam Tahun Baru Live', 'Musik', '2026-12-31', '19.00 WIB', 'Lawang Sewu Semarang',
                'Konser lima band lokal dan hitung mundur tengah malam.',
                [['name' => 'Festival', 'price' => 175000], ['name' => 'VIP', 'price' => 450000]]],
            ['Startup Day Seminar', 'Seminar', '2027-01-22', '09.00–16.00 WIB', 'Gedung Serba Guna Universitas Diponegoro',
                'Sesi bersama founder tentang membangun MVP, pendanaan awal, dan tim.',
                [['name' => 'Peserta', 'price' => 50000], ['name' => 'Peserta + workshop', 'price' => 120000]]],
        ];

        foreach ($events as [$title, $category, $date, $time, $location, $description, $tickets]) {
            Event::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'category' => $category,
                'date' => $date,
                'time' => $time,
                'location' => $location,
                'description' => $description,
                'tickets' => $tickets,
            ]);
        }

        // Poster asli: slug event => berkas di public/images
        $images = [
            'hk-fun-run-10k' => 'events/magelang-run-10k.jpg',
            'malang-bersepeda' => 'events/fun-bike-merapi.jpg',
            'pameran-seni-rupa-jogja' => 'events/pameran-seni-rupa-jogja.jpg',
            'b2b-tech-asia-expo-2026' => 'events/tech-expo.jpg',
            'bazar-umkm-akhir-tahun' => 'events/bazar-umkm.jpg',
            'malam-tahun-baru-live' => 'events/festival-musik.jpg',
            'startup-day-seminar' => 'events/startup-day.jpg',
            'bazar-buku-murah' => 'events/bazar-buku.jpg',
        ];

        foreach ($images as $slug => $imagePath) {
            Event::where('slug', $slug)->update(['image' => $imagePath]);
        }

        // Titik lokasi event (lintang, bujur) untuk pencarian hotel terdekat
        $coords = [
            'hk-fun-run-10k'          => [-7.476962440346705, 110.21830712483353], // Alun-Alun Magelang
            'malang-bersepeda'        => [-7.982455118857315, 112.63086493833538], // Alun-Alun Malang
            'pameran-seni-rupa-jogja' => [-7.815162650183099, 110.34930553833205], // lokasi pameran
            'b2b-tech-asia-expo-2026' => [-6.224317044342776, 106.82865006529123], // Kuningan City Grand Ballroom
            'bazar-umkm-akhir-tahun'  => [-7.4700642747675, 110.2213528364762],    // Lapangan Rindam Magelang
            'bazar-buku-murah'        => [-7.799428101380334, 110.40418494045348], // Jogja Expo Center
            'malam-tahun-baru-live'   => [-6.984029095168164, 110.41079633224659], // Lawang Sewu
            'startup-day-seminar'     => [-7.053138835321605, 110.43309010763384], // Muladi Dome Undip
        ];

        foreach ($coords as $slug => [$lat, $lng]) {
            Event::where('slug', $slug)->update(['latitude' => $lat, 'longitude' => $lng]);
        }
    }
}