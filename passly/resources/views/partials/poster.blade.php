@php($img = $event->image ? asset('images/' . $event->image) : null)
<div class="pst {{ $event->category }} {{ ($big ?? false) ? 'big' : '' }} {{ $img ? 'has-img' : '' }}"
     data-i="{{ $event->icon }}"
     @if ($img) style="background-image:linear-gradient(to top,rgba(0,0,0,.7),rgba(0,0,0,.05) 60%),url('{{ $img }}')" @endif>
    <small>{{ $event->category }}</small>
    <b>{{ $event->title }}</b>
    <span>{{ $event->date->translatedFormat('d M Y') }}</span>
</div>