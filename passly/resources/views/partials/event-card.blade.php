<a class="pc" href="{{ route('events.show', $event) }}">
    @include('partials.poster', ['event' => $event])
    <div class="pr"><span>Mulai dari</span> Rp {{ number_format($event->min_price, 0, ',', '.') }}</div>
    <div>{{ $event->title }}</div>
    <div class="mut">{{ $event->category }} · {{ $event->date->translatedFormat('d M Y') }}</div>
    <div class="mut">{{ $event->location }}</div>
</a>