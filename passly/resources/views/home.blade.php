@extends('layouts.app')

@section('bodyclass', 'home wide')

@section('hero')
<section class="slides" aria-label="Sorotan event">
    <a class="slide on" href="{{ route('events.index', ['category' => 'Musik']) }}"
       style="background-image:url('{{ asset('images/hero/konser.jpg') }}')" aria-label="Lihat event musik"></a>
    <a class="slide" href="{{ route('events.index', ['category' => 'Olahraga']) }}"
       style="background-image:url('{{ asset('images/hero/lari.jpg') }}')" aria-label="Lihat event olahraga"></a>
    <a class="slide" href="{{ route('events.index', ['category' => 'Pameran']) }}"
       style="background-image:url('{{ asset('images/hero/pameran.jpg') }}')" aria-label="Lihat event pameran"></a>
    <div class="dots">
        <button type="button" class="on" aria-label="Foto 1"></button>
        <button type="button" aria-label="Foto 2"></button>
        <button type="button" aria-label="Foto 3"></button>
    </div>
</section>
@endsection

@section('content')
    <div class="sec-head">
        <h2>Event populer</h2>
    </div>
    <div class="grid">
        @foreach ($events as $event)
            @include('partials.event-card', ['event' => $event])
        @endforeach
    </div>

    <div class="sec-head">
        <h2>Event Seru Untukmu</h2>
        <a href="{{ route('events.index') }}">Lihat semua</a>
    </div>
    <div class="grid">
        @foreach ($allEvents as $event)
            @include('partials.event-card', ['event' => $event])
        @endforeach
    </div>
@endsection

@push('scripts')
<script>
const slides = [...document.querySelectorAll('.slide')];
const dots = [...document.querySelectorAll('.dots button')];
let i = 0, timer;

function show(n) {
    i = (n + slides.length) % slides.length;
    slides.forEach((s, k) => s.classList.toggle('on', k === i));
    dots.forEach((d, k) => d.classList.toggle('on', k === i));
}
function start() { timer = setInterval(() => show(i + 1), 5000); }

dots.forEach((d, k) => d.addEventListener('click', () => { clearInterval(timer); show(k); start(); }));
start();

// Menu jadi putih solid saat halaman digulir
const onScroll = () => document.body.classList.toggle('scrolled', window.scrollY > 40);
addEventListener('scroll', onScroll);
onScroll();
</script>
@endpush