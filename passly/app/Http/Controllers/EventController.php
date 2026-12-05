<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public const CATEGORIES = ['Olahraga', 'Pameran', 'Bazar', 'Musik', 'Seminar'];

    public function home()
    {
        $events = Event::orderBy('id')->take(4)->get();

        return view('home', ['events' => $events]);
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

    public function show(Event $event)
    {
        return view('events.show', ['event' => $event]);
    }
}