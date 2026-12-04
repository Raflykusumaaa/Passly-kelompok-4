<div class="pst {{ $event->category }}" data-i="{{ $event->icon }}">
    <small>{{ $event->category }}</small>
    <b>{{ $event->title }}</b>
    <span>{{ $event->date->translatedFormat('d M Y') }}</span>
</div>
