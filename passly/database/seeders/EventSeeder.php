<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
{
    $events = [
        ['Magelang Run 10K', 'Olahraga', '2026-12-20', '05.30 WIB', 'Alun-Alun Magelang',
            'Lari pagi mengelilingi pusat kota. Tersedia kategori 5K dan 10K, medali untuk semua finisher.',
            [['name' => 'Fun Run 5K', 'price' => 150000], ['name' => 'Race 10K', 'price' => 200000]]],
        ['Fun Bike Merapi', 'Olahraga', '2027-01-10', '06.00 WIB', 'Kaliurang, Sleman',
            'Gowes santai 25 km dengan pemandangan lereng Merapi. Termasuk snack dan sertifikat.',
            [['name' => 'Umum', 'price' => 120000], ['name' => 'Paket jersey', 'price' => 220000]]],
        ['Pameran Seni Rupa Jogja', 'Pameran', '2026-12-18', '10.00–20.00 WIB', 'Taman Budaya Yogyakarta',
            'Karya lukis, patung, dan instalasi dari 40 seniman muda.',
            [['name' => 'Reguler', 'price' => 35000], ['name' => 'Terusan 3 hari', 'price' => 85000]]],
        ['Tech & Gadget Expo', 'Pameran', '2027-01-08', '10.00–21.00 WIB', 'Gedung Pameran Semarang',
            'Pameran gawai, perangkat pintar, dan startup lokal dengan demo langsung.',
            [['name' => 'Harian', 'price' => 25000], ['name' => 'VIP', 'price' => 90000]]],
        ['Bazar UMKM Akhir Tahun', 'Bazar', '2026-12-27', '09.00–21.00 WIB', 'Lapangan Kota Magelang',
            'Seratus lapak kuliner, fesyen, dan kerajinan dari pelaku UMKM.',
            [['name' => 'Masuk', 'price' => 10000], ['name' => 'Masuk + voucher belanja', 'price' => 50000]]],
        ['Bazar Buku Murah', 'Bazar', '2027-01-15', '10.00–20.00 WIB', 'Gedung Serbaguna Yogyakarta',
            'Buku baru dan bekas dengan diskon hingga 70%, plus bedah buku setiap sore.',
            [['name' => 'Masuk', 'price' => 5000], ['name' => 'Paket tote bag', 'price' => 45000]]],
        ['Malam Tahun Baru Live', 'Musik', '2026-12-31', '19.00 WIB', 'Taman Kota Semarang',
            'Konser lima band lokal dan hitung mundur tengah malam.',
            [['name' => 'Festival', 'price' => 175000], ['name' => 'VIP', 'price' => 450000]]],
        ['Startup Day Seminar', 'Seminar', '2027-01-22', '09.00–16.00 WIB', 'Aula Kampus Semarang',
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
}
}
