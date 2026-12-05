<?php

namespace App\Http\Controllers;

use App\Models\Order;

// Smart Journey: rekomendasi hotel terdekat setelah tiket dibeli
class JourneyController extends Controller
{
    public function success(Order $order)
    {
        abort_unless(in_array($order->code, session('orders', [])), 403);

        return view('success', ['order' => $order->load('event.hotels')]);
    }
}