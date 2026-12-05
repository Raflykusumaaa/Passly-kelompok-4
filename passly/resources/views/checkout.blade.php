@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="crumb">Checkout</div>
<h1>Checkout</h1>

<div class="box">
    <b>{{ $event->title }}</b>
    <div class="mut">{{ $event->date->translatedFormat('d M Y') }} · {{ $event->location }}</div>
    @foreach ($cart['items'] as $item)
        <div class="tk">
            <span>{{ $item['name'] }} × {{ $item['qty'] }}</span>
            <span>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
        </div>
    @endforeach
    <div class="tk"><b>Total</b><b>Rp {{ number_format($cart['total'], 0, ',', '.') }}</b></div>
</div>

<form method="POST" action="{{ route('orders.store') }}">
    @csrf
    <div class="box">
        <b>Data pemesan</b>
        <div class="row" style="margin-top:8px">
            <input name="name" placeholder="Nama lengkap" value="{{ old('name') }}">
            <input name="email" placeholder="Email" value="{{ old('email') }}">
        </div>
    </div>

    <div class="box">
        <b>Metode pembayaran</b><br>
        <label><input type="radio" name="payment" value="va" checked> Transfer virtual account</label><br>
        <label><input type="radio" name="payment" value="ewallet"> E-wallet</label><br>
        <label><input type="radio" name="payment" value="card"> Kartu debit/kredit</label>
    </div>

    @if ($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <button class="btn">Bayar (simulasi)</button>
    <a class="btn o" href="{{ route('events.show', $event) }}">Ubah pilihan</a>
</form>
@endsection