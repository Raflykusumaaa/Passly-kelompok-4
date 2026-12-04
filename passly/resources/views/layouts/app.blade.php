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
            <a class="logo" href="/">Passly</a>
            <nav class="cats">
                <a href="#">Olahraga</a>
                <a href="#">Pameran</a>
                <a href="#">Bazar</a>
                <a href="#">Musik</a>
                <a href="#">Seminar</a>
            </nav>
        </div>
    </div>
</header>
<main>
    @yield('content')
</main>
</body>
</html>