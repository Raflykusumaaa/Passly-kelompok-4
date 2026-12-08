<?php

namespace Database\Seeders;
use App\Models\Event;
use App\Models\Hotel;
use Illuminate\Support\Str;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        
        $hotelData = [
            'mgl' => [['Hotel Alun Inn', 8.1, 320000], ['Griya Tidar', 7.8, 275000], ['Merapi View Stay', 8.6, 450000]],
            'jog' => [['Malioboro Stay', 8.3, 380000], ['Kraton Guesthouse', 7.9, 290000], ['Taman Sari Hotel', 8.7, 520000]],
            'smg' => [['Simpang Inn', 8.0, 340000], ['Tugu Muda Hotel', 8.4, 410000], ['Kota Lama Stay', 7.7, 260000]],
        ];

        $hotels = [];
        foreach ($hotelData as $area => $list) {
            foreach ($list as [$name, $rating, $price]) {
                $hotels[$area][] = Hotel::create(['name' => $name, 'rating' => $rating, 'price' => $price]);
            }
        }

   
        $map = [
            'HK Fun Run 10K' => ['mgl', [0.4, 1.1, 2.3]],
            'Malang bersepeda' => ['jog', [3.2, 1.4, 6.8]],
            'Pameran Seni Rupa Jogja' => ['jog', [0.8, 1.9, 2.6]],
            'B2B Tech Asia Expo 2026' => ['smg', [1.2, 0.6, 2.1]],
            'Bazar UMKM Akhir Tahun' => ['mgl', [2.0, 0.9, 3.5]],
            'Bazar Buku Murah' => ['jog', [1.5, 0.7, 2.9]],
            'Malam Tahun Baru Live' => ['smg', [0.5, 1.8, 2.7]],
            'Startup Day Seminar' => ['smg', [1.0, 2.2, 0.4]],
        ];

        foreach ($map as $title => [$area, $distances]) {
            $event = Event::where('slug', Str::slug($title))->firstOrFail();
            foreach ($hotels[$area] as $i => $hotel) {
                $event->hotels()->attach($hotel->id, ['distance_km' => $distances[$i]]);
            }
        }
    }
}
