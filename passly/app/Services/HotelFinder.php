<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Hotel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HotelFinder
{
    private const OVERPASS = [
        'https://overpass-api.de/api/interpreter',
        'https://overpass.kumi.systems/api/interpreter',
    ];

    /** Cari hotel terdekat lalu simpan ke database. Mengembalikan jumlah hotel. */
    public function syncEvent(Event $event): int
    {
        if (! $event->latitude || ! $event->longitude) {
            return 0;
        }

        $lat = (float) $event->latitude;
        $lng = (float) $event->longitude;

        try {
            $found = $this->search($lat, $lng);
        } catch (\Throwable $e) {
            Log::warning("Overpass gagal untuk {$event->slug}, pakai fallback: " . $e->getMessage());
            $found = $this->buildFallback($event->slug, $lat, $lng);
        }

        if (empty($found)) {
            $found = $this->buildFallback($event->slug, $lat, $lng);
        }

        DB::transaction(function () use ($event, $found) {
            $event->hotels()->detach();

            foreach ($found as $h) {
                $hotel = Hotel::updateOrCreate(
                    ['external_id' => $h['external_id']],
                    [
                        'name' => $h['name'],
                        'address' => $h['address'],
                        'latitude' => $h['lat'],
                        'longitude' => $h['lng'],
                        'rating' => $h['rating'] ?? 0,
                        'price' => 0,
                    ]
                );

                $event->hotels()->attach($hotel->id, ['distance_km' => $h['km']]);
            }

            $event->update(['hotels_synced_at' => now()]);
        });

        return count($found);
    }

    /** Bangun data fallback dan hitung jarak (km) otomatis dari titik event. */
    private function buildFallback(string $slug, float $eventLat, float $eventLng): array
    {
        $maxKm = (int) config('services.hotels.radius_m', 5000) / 1000;
        $maxItems = (int) config('services.hotels.max', 6);

        return collect($this->fallbackHotels($slug))
            ->map(function ($h) use ($eventLat, $eventLng) {
                $h['km'] = round($this->distanceKm($eventLat, $eventLng, (float) $h['lat'], (float) $h['lng']), 1);
                return $h;
            })
            ->filter(fn ($h) => $h['km'] <= $maxKm)
            ->sortBy('km')
            ->take($maxItems)
            ->values()
            ->all();
    }

    /** Data hotel cadangan per slug event saat Overpass gagal atau kosong. */
    private function fallbackHotels(string $slug): array
    {
        $map = [
            'hk-fun-run-10k' => [
                [
                    'external_id' => 'local:hk-fun-run-10k-1',
                    'name' => 'Hotel Trio Magelang',
                    'address' => 'Jl. Jenderal Sudirman No. 76, Magelang',
                    'lat' => -7.479500,
                    'lng' => 110.217800,
                    'rating' => null,
                ],
                [
                    'external_id' => 'local:hk-fun-run-10k-2',
                    'name' => 'Atria Hotel Magelang',
                    'address' => 'Jl. Jenderal Sudirman No. 42, Magelang',
                    'lat' => -7.486500,
                    'lng' => 110.218500,
                    'rating' => null,
                ],
            ],
            'malang-bersepeda' => [
                [
                    'external_id' => 'local:malang-bersepeda-1',
                    'name' => 'Hotel Tugu Malang',
                    'address' => 'Jl. Tugu No. 3, Malang',
                    'lat' => -7.977500,
                    'lng' => 112.631500,
                    'rating' => null,
                ],
                [
                    'external_id' => 'local:malang-bersepeda-2',
                    'name' => 'Whiz Prime Hotel Basuki Rahmat Malang',
                    'address' => 'Jl. Basuki Rahmat No. 85-87, Malang',
                    'lat' => -7.979800,
                    'lng' => 112.630200,
                    'rating' => null,
                ],
            ],
            'pameran-seni-rupa-jogja' => [
                [
                    'external_id' => 'local:pameran-jogja-1',
                    'name' => 'The Phoenix Hotel Yogyakarta',
                    'address' => 'Jl. Jenderal Sudirman No. 9, Yogyakarta',
                    'lat' => -7.783000,
                    'lng' => 110.367000,
                    'rating' => null,
                ],
                [
                    'external_id' => 'local:pameran-jogja-2',
                    'name' => 'Hotel Santika Premiere Jogja',
                    'address' => 'Jl. Jenderal Sudirman No. 19, Yogyakarta',
                    'lat' => -7.783400,
                    'lng' => 110.369500,
                    'rating' => null,
                ],
            ],
            'bazar-umkm-akhir-tahun' => [
                [
                    'external_id' => 'local:bazar-umkm-1',
                    'name' => 'Hotel Trio Magelang',
                    'address' => 'Jl. Jenderal Sudirman No. 76, Magelang',
                    'lat' => -7.479500,
                    'lng' => 110.217800,
                    'rating' => null,
                ],
            ],
            'bazar-buku-murah' => [
                [
                    'external_id' => 'local:bazar-buku-1',
                    'name' => 'Grand Mercure Yogyakarta Adisucipto',
                    'address' => 'Jl. Laksda Adisucipto No. 80, Yogyakarta',
                    'lat' => -7.782600,
                    'lng' => 110.402500,
                    'rating' => null,
                ],
            ],
            'malam-tahun-baru-live' => [
                [
                    'external_id' => 'local:malam-tahun-baru-1',
                    'name' => 'Hotel Tentrem Semarang',
                    'address' => 'Jl. Gajahmada No. 123, Semarang',
                    'lat' => -6.982500,
                    'lng' => 110.421500,
                    'rating' => null,
                ],
                [
                    'external_id' => 'local:malam-tahun-baru-2',
                    'name' => 'Louis Kienne Hotel Pandanaran',
                    'address' => 'Jl. Pandanaran No. 18, Semarang',
                    'lat' => -6.986200,
                    'lng' => 110.415000,
                    'rating' => null,
                ],
            ],
            'startup-day-seminar' => [
                [
                    'external_id' => 'local:startup-day-1',
                    'name' => 'Horison Ultima Nindya Semarang',
                    'address' => 'Jl. Brigjen Sudiarto No. 496, Semarang',
                    'lat' => -7.018500,
                    'lng' => 110.456000,
                    'rating' => null,
                ],
            ],
            'b2b-tech-asia-expo-2026' => [
                [
                    'external_id' => 'local:b2b-tech-expo-1',
                    'name' => 'Amaris Hotel Dr. Satrio Kuningan',
                    'address' => 'Jl. Prof. DR. Satrio No. 10, Kuningan, Jakarta',
                    'lat' => -6.221800,
                    'lng' => 106.829200,
                    'rating' => null,
                ],
                [
                    'external_id' => 'local:b2b-tech-expo-2',
                    'name' => 'The Westin Jakarta',
                    'address' => 'Jl. H. R. Rasuna Said Kav. C-22A, Kuningan, Jakarta',
                    'lat' => -6.220500,
                    'lng' => 106.832500,
                    'rating' => null,
                ],
            ],
        ];

        return $map[$slug] ?? [];
    }
   

    /** Hotel dalam radius, diurutkan dari yang terdekat. */
    public function search(float $lat, float $lng): array
    {
        $radius = (int) config('services.hotels.radius_m');

        $raw = config('services.hotels.provider') === 'google'
            ? $this->fromGoogle($lat, $lng, $radius)
            : $this->fromOverpass($lat, $lng, $radius);

        return collect($raw)
            ->map(function ($h) use ($lat, $lng) {
                $h['km'] = round($this->distanceKm($lat, $lng, (float) $h['lat'], (float) $h['lng']), 1);
                return $h;
            })
            ->filter(fn ($h) => $h['km'] <= $radius / 1000)
            ->unique('external_id')
            ->sortBy('km')
            ->take((int) config('services.hotels.max'))
            ->values()
            ->all();
    }

    private function fromOverpass(float $lat, float $lng, int $radius): array
    {
        $query = sprintf(
            '[out:json][timeout:25];nwr["tourism"~"^(hotel|guest_house|hostel|motel|apartment|resort|chalet)$"]["name"](around:%d,%F,%F);out center 50;',
            $radius, $lat, $lng
        );

        foreach (self::OVERPASS as $url) {
            try {
                $res = Http::timeout(25)
                    ->withUserAgent(config('services.hotels.user_agent'))
                    ->asForm()
                    ->post($url, ['data' => $query]);

                // Overpass bisa membalas 200 dengan "remark" kalau query kehabisan waktu
                if ($res->failed() || $res->json('remark')) {
                    continue;
                }

                return collect($res->json('elements', []))->map(function ($el) {
                    $tags = $el['tags'] ?? [];
                    $lat = $el['lat'] ?? ($el['center']['lat'] ?? null);
                    $lng = $el['lon'] ?? ($el['center']['lon'] ?? null);

                    if (! $lat || ! $lng) {
                        return null;
                    }

                    return [
                        'external_id' => 'osm:' . $el['type'] . '/' . $el['id'],
                        'name' => $tags['name'],
                        'address' => trim(($tags['addr:street'] ?? '') . ' ' . ($tags['addr:housenumber'] ?? '')) ?: null,
                        'lat' => $lat,
                        'lng' => $lng,
                        'rating' => null,
                    ];
                })->filter()->values()->all();
            } catch (\Throwable $e) {
                Log::warning('Overpass gagal: ' . $e->getMessage());
            }
        }

        throw new \RuntimeException('Semua server Overpass gagal dihubungi.');
    }

    private function fromGoogle(float $lat, float $lng, int $radius): array
    {
        $res = Http::timeout(15)
            ->withHeaders([
                'X-Goog-Api-Key' => config('services.hotels.google_key'),
                'X-Goog-FieldMask' => 'places.id,places.displayName,places.formattedAddress,places.location,places.rating',
            ])
            ->post('https://places.googleapis.com/v1/places:searchNearby', [
                'includedTypes' => ['lodging'],
                'maxResultCount' => 20,
                'rankPreference' => 'DISTANCE',
                'locationRestriction' => ['circle' => [
                    'center' => ['latitude' => $lat, 'longitude' => $lng],
                    'radius' => (float) $radius,
                ]],
            ]);

        $res->throw();

        return collect($res->json('places', []))->map(fn ($p) => [
            'external_id' => 'g:' . $p['id'],
            'name' => $p['displayName']['text'] ?? 'Penginapan',
            'address' => $p['formattedAddress'] ?? null,
            'lat' => $p['location']['latitude'],
            'lng' => $p['location']['longitude'],
            'rating' => $p['rating'] ?? null,
        ])->all();
    }

    /** Jarak dua titik (km), rumus haversine. */
    private function distanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 6371 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}