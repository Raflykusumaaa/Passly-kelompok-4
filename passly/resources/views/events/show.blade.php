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

<h2>Pilih tiket</h2>
<form id="f" class="box" method="POST" action="{{ route('cart.store', $event) }}">
    @csrf
    @foreach ($event->tickets as $i => $t)
        <div class="tk">
            <div>
                <b>{{ $t['name'] }}</b>
                <div class="mut">Rp {{ number_format($t['price'], 0, ',', '.') }}</div>
            </div>
            <div class="qty">
                <button type="button" onclick="chg({{ $i }}, -1)">−</button>
                <span id="n{{ $i }}">0</span>
                <button type="button" onclick="chg({{ $i }}, 1)">+</button>
                <input type="hidden" id="q{{ $i }}" name="qty[{{ $i }}]" value="0">
            </div>
        </div>
    @endforeach
</form>

<h2>Hotel terdekat dari lokasi</h2>
<div class="hs">
    @forelse ($event->hotels as $hotel)
       @include('partials.hotel-card', ['hotel' => $hotel, 'event' => $event])
    @empty
        <p class="mut">Belum ada hotel terdata dalam radius 3 km dari lokasi ini.</p>
    @endforelse
</div>

<div class="bar">
    <div class="w">
        <div>
            <span class="mut" id="lbl">Mulai dari</span><br>
            <b style="font-size:20px" id="tot">Rp {{ number_format(collect($event->tickets)->min('price'), 0, ',', '.') }}</b>
        </div>
        <div>
            @error('qty')<span class="err">{{ $message }}</span>@enderror
            <button class="btn" form="f">Beli tiket</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const prices = @json(collect($event->tickets)->pluck('price'));
function chg(i, d) {
    const el = document.getElementById('q' + i);
    el.value = Math.max(0, Math.min(10, +el.value + d));
    document.getElementById('n' + i).textContent = el.value;
    let t = 0;
    prices.forEach((p, k) => t += p * (+document.getElementById('q' + k).value));
    document.getElementById('lbl').textContent = t ? 'Total' : 'Mulai dari';
    document.getElementById('tot').textContent = 'Rp ' + (t || Math.min(...prices)).toLocaleString('id-ID');
}
</script>
@endpush
