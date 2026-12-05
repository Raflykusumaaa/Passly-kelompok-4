<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Simpan pilihan tiket ke session, lalu lanjut ke checkout
    public function cart(Request $request, Event $event)
    {
        $qty = $request->validate([
            'qty' => 'required|array',
            'qty.*' => 'integer|min:0|max:10',
        ])['qty'];

        $items = [];
        $total = 0;
        foreach ($event->tickets as $i => $ticket) {
            $q = (int) ($qty[$i] ?? 0);
            if ($q > 0) {
                $items[] = ['name' => $ticket['name'], 'qty' => $q, 'price' => $ticket['price']];
                $total += $q * $ticket['price'];
            }
        }

        if (! $items) {
            return back()->withErrors(['qty' => 'Pilih jumlah tiket dulu.']);
        }

        session(['cart' => ['event_id' => $event->id, 'items' => $items, 'total' => $total]]);

        return redirect()->route('checkout');
    }

    public function checkout()
    {
        $cart = session('cart');
        if (! $cart) {
            return redirect()->route('events.index');
        }

        return view('checkout', ['cart' => $cart, 'event' => Event::findOrFail($cart['event_id'])]);
    }
}