@extends('layouts.app')
@section('title', $event->title)

@section('content')
<div class="crumb">
    <a href="{{ route('home') }}">Beranda</a> /
    <a href="{{ route('events.index') }}">Event</a> /
    <a href="{{ route('events.index', ['category' => $event->category]) }}">{{ $event->category }}</a>
</div>

<h1>{{ $event->title }}</h1>
@include('partials.poster', ['event' => $event, 'big' => true])

<div class="box">
    <b>Tanggal:</b> {{ $event->date->translatedFormat('d F Y') }}, {{ $event->time }}<br>
    <b>Lokasi:</b> {{ $event->location }}
</div>

<h2>Deskripsi</h2>
<p>{{ $event->description }}</p>

<h2>Jenis tiket</h2>
<div class="box">
    @foreach ($event->tickets as $t)
        <div class="tk">
            <b>{{ $t['name'] }}</b>
            <span>Rp {{ number_format($t['price'], 0, ',', '.') }}</span>
        </div>
    @endforeach
</div>
@endsection
