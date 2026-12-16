@extends('layouts.app')
@section('title', 'Tiket Saya')

@section('content')
<h1>Tiket Saya</h1>

@forelse ($orders as $o)
    <div class="box">
        <div class="mut">{{ $o->code }}</div>
        <b>{{ $o->event->title }}</b>
        <div class="mut">
            {{ $o->event->date->translatedFormat('d M Y') }}, {{ $o->event->time }} · {{ $o->event->location }}
        </div>

        @foreach ($o->items as $i)
            <div>{{ $i['name'] }} × {{ $i['qty'] }}</div>
        @endforeach

        <div style="margin-top:6px">
            <b>Hotel tersimpan:</b>
            {{ collect($o->saved_hotels ?? [])->map(fn ($id) => $hotelNames[$id] ?? null)->filter()->join(', ') ?: 'belum ada' }}
        </div>
    </div>
@empty
    <p class="mut">Belum ada tiket. Pilih event dan beli tiket pertamamu.</p>
    <a class="btn" href="{{ route('events.index') }}">Cari event</a>
@endforelse
@endsection