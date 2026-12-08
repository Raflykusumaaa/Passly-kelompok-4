<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Services\HotelFinder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    public const CATEGORIES = ['Olahraga', 'Pameran', 'Bazar', 'Musik', 'Seminar'];

    public function home()
    {
        return view('home', [
            'events' => Event::orderBy('id')->take(4)->get(),
            'allEvents' => Event::orderBy('date')->get(),
        ]);
    }

    public function index(Request $request)
    {
        $events = Event::query()
            ->when($request->query('category'), fn ($q, $c) => $q->where('category', $c))
            ->when($request->query('q'), fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderBy('date')
            ->get();

        return view('events.index', ['events' => $events]);
    }

    public function show(Event $event, HotelFinder $finder)
    {
    // Perbarui hotel kalau belum pernah dicari atau datanya lebih dari 7 hari.
    // Cache::add mencegah percobaan berulang (maksimal sekali per 10 menit per event).
        $stale = $event->latitude
            && (! $event->hotels_synced_at || $event->hotels_synced_at->lt(now()->subDays(7)));

        if ($stale && Cache::add("hotel-sync:{$event->id}", true, 600)) {
            try {
                $finder->syncEvent($event);
            } catch (\Throwable $e) {
                Log::warning('Sync hotel gagal: ' . $e->getMessage());
            }
        }

        return view('events.show', ['event' => $event->load('hotels')]);
    }
}