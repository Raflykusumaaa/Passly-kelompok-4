<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Passly') – Tiket Event</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@yield('bodyclass')">
<header>
    <div class="top">Beli tiket event, dapat rekomendasi hotel terdekat</div>
    <div class="w">
        <div class="hm">
            <a class="logo" href="{{ route('home') }}">Passly</a>

            <nav class="cats">
                @foreach (\App\Http\Controllers\EventController::CATEGORIES as $c)
                    <a href="{{ route('events.index', ['category' => $c]) }}"
                       class="{{ request('category') === $c ? 'on' : '' }}">{{ $c }}</a>
                @endforeach
            </nav>

            <form class="srch" action="{{ route('events.index') }}">
                <input name="q" placeholder="Cari event" value="{{ request('q') }}">
            </form>
            <a class="ic" href="{{ route('tickets') }}" title="Tiket Saya">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 016 0v2"/></svg>
                @if (count(session('orders', [])))
                    <b>{{ count(session('orders', [])) }}</b>
                @endif
            </a>
        </div>
    </div>
</header>
@yield('hero')
<main>
    @yield('content')
    @stack('scripts')
</main>
<footer class="w mut" style="font-size:13px;padding-bottom:110px">
    Prototipe tugas kuliah Technopreneurship. Pembelian tiket hanya simulasi.
    Harga dan rating hotel bersifat perkiraan, cek ke penyelenggara atau situs hotel.
    <br>Data hotel: © OpenStreetMap contributors (lisensi ODbL).
</footer>
</body>
</html>