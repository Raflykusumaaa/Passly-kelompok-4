<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Hotel;
use App\Models\HotelClick;
use Illuminate\Http\Request;

class HotelLinkController extends Controller
{
    // Situs tujuan per OTA
    private const OTAS = [
        'agoda' => 'agoda.com',
        'traveloka' => 'traveloka.com',
        'tiket' => 'tiket.com',
    ];

    public function go(Request $request, Hotel $hotel, string $ota)
    {
        abort_unless(isset(self::OTAS[$ota]), 404);

        $event = Event::where('slug', $request->query('event'))->first();

        HotelClick::create([
            'hotel_id' => $hotel->id,
            'event_id' => $event?->id,
            'ota' => $ota,
        ]);

        // Sementara: pencarian Google dibatasi ke situs OTA.
        // Nanti ganti dengan link afiliasi/deep link resmi.
        $query = 'site:' . self::OTAS[$ota] . ' ' . $hotel->name . ' ' . ($event?->location ?? '');

        return redirect()->away('https://www.google.com/search?q=' . urlencode($query));
    }
}