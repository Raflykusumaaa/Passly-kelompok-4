@extends('layouts.app')

@section('content')
<div class="hero">
    <h1>One Platform, Every Journey.</h1>
    <p class="mut">Pesan tiket event, lalu lihat hotel terdekat dari lokasi acara.</p>
</div>

<h2>Event populer</h2>
<div class="grid">
    @foreach ($events as $event)
        @include('partials.event-card', ['event' => $event])
    @endforeach
</div>
@endsection