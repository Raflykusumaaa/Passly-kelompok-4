<div class="pst {{ $event->category }} {{ ($big ?? false) ? 'big' : '' }}" data-i="{{ $event->icon }}">
    <small>{{ $event->category }}</small>
    <b>{{ $event->title }}</b>
    <span>{{ $event->date->translatedFormat('d M Y') }}</span>
</div>
