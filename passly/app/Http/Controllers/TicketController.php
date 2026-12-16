<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Order;

class TicketController extends Controller
{
    public function index()
    {
        $orders = Order::with('event')
            ->whereIn('code', session('orders', []))
            ->latest()
            ->get();

        return view('tickets', [
            'orders' => $orders,
            'hotelNames' => Hotel::pluck('name', 'id'),
        ]);
    }
}