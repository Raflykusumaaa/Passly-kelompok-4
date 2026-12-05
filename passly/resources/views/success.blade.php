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
<p class="mut">Ini rekomendasi, bukan pemesanan kamar.</p>
<div class="hs">
    @foreach ($order->event->hotels as $hotel)
        @include('partials.hotel-card', ['hotel' => $hotel])
    @endforeach
</div>

<p><a class="btn" href="{{ route('events.index') }}">Cari event lain</a></p>
@endsection