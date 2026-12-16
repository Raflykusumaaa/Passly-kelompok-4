@extends('layouts.app')
@section('bodyclass', 'wide')
@section('title', 'Event')

@section('content')
<h1>Event</h1>

<form action="{{ route('events.index') }}">
    <input name="q" placeholder="Cari nama event" value="{{ request('q') }}">
    @if (request('category'))
        <input type="hidden" name="category" value="{{ request('category') }}">
    @endif
</form>

<div class="chips">
    <a class="chip {{ request('category') ? '' : 'on' }}" href="{{ route('events.index') }}">Semua</a>
    @foreach (\App\Http\Controllers\EventController::CATEGORIES as $c)
        <a class="chip {{ request('category') === $c ? 'on' : '' }}"
           href="{{ route('events.index', ['category' => $c]) }}">{{ $c }}</a>
    @endforeach
</div>

<div class="grid">
    @forelse ($events as $event)
        @include('partials.event-card', ['event' => $event])
    @empty
        <p class="mut">Event tidak ditemukan. Coba kata kunci atau kategori lain.</p>
    @endforelse
</div>
@endsection