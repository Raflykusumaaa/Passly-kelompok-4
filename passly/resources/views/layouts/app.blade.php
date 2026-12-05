<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Passly') – Tiket Event</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header>
    <div class="top">Beli tiket event, dapat rekomendasi hotel terdekat</div>
    <div class="w">
        <div class="hm">
            <form class="srch" action="{{ route('events.index') }}">
                <input name="q" placeholder="Cari event" value="{{ request('q') }}">
            </form>
            <a class="logo" href="/">Passly</a>
            @foreach (\App\Http\Controllers\EventController::CATEGORIES as $c)
                <a href="{{ route('events.index', ['category' => $c]) }}"
                class="{{ request('category') === $c ? 'on' : '' }}">{{ $c }}</a>
            @endforeach
        </div>
    </div>
</header>
<main>
    @yield('content')
</main>
</body>
</html>