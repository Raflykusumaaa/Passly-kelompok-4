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

<a class="btn o" href="{{ route('events.show', $event) }}">Ubah pilihan</a>
@endsection