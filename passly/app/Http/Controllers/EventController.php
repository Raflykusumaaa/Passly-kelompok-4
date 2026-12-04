<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function home()
    {
        $events = Event::orderBy('id')->take(4)->get();

        return view('home', ['events' => $events]);
    }
}