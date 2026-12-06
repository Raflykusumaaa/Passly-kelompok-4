<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Str;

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

    // Buat pesanan (pembayaran hanya simulasi)
    public function store(Request $request)
    {
        $cart = session('cart');
        if (! $cart) {
            return redirect()->route('events.index');
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'payment' => 'required|in:va,ewallet,card',
        ]);

        $order = Order::create([
            'code' => 'PSL-' . Str::upper(Str::random(5)),
            'event_id' => $cart['event_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'payment' => $data['payment'],
            'items' => $cart['items'],
            'total' => $cart['total'],
        ]);

        session()->push('orders', $order->code);
        session()->forget('cart');

        return redirect()->route('orders.success', $order);
    }
}