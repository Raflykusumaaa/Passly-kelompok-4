<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

// Smart Journey: rekomendasi hotel terdekat setelah tiket dibeli
class JourneyController extends Controller
{
    public function success(Order $order)
    {
        $this->authorizeOrder($order);

        return view('success', ['order' => $order->load('event.hotels')]);
    }

    public function saveHotels(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        $data = $request->validate([
            'hotels' => 'array',
            'hotels.*' => 'integer|exists:hotels,id',
        ]);

        $order->update(['saved_hotels' => $data['hotels'] ?? []]);

        return redirect()->route('tickets');
    }

    // Pesanan hanya boleh dibuka oleh pemiliknya (kodenya ada di session)
    private function authorizeOrder(Order $order): void
    {
        abort_unless(in_array($order->code, session('orders', [])), 403);
    }
}