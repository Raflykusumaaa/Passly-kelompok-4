@extends('layouts.app')
@section('title', 'Pembayaran berhasil')

@section('content')
<h1>Pembayaran berhasil</h1>

<div class="box">
    Kode booking: <b>{{ $order->code }}</b><br>
    {{ $order->event->title }} · {{ $order->event->date->translatedFormat('d M Y') }}<br>
    Total Rp {{ number_format($order->total, 0, ',', '.') }}
</div>

<h2>Hotel terdekat dari {{ $order->event->location }}</h2>
<p class="mut">Pilih hotel yang ingin disimpan ke Tiket Saya. Ini rekomendasi, bukan pemesanan kamar.</p>

<form method="POST" action="{{ route('orders.hotels', $order) }}">
    @csrf
        <div class="hs">
            @foreach ($order->event->hotels as $hotel)
    @include('partials.hotel-card', ['hotel' => $hotel, 'event' => $order->event, 'selectable' => true])
            @endforeach
        </div>
    <p>
        <button class="btn">Simpan dan lihat Tiket Saya</button>
        <a class="btn o" href="{{ route('tickets') }}">Lewati</a>
    </p>
</form>
@endsection