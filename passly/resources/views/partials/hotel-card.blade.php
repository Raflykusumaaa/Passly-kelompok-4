<div class="card s">
    @php($himg = $hotel->image ? asset('images/' . $hotel->image) : null)
    <div class="hot {{ $himg ? 'has-img' : '' }}" @if ($himg) style="background-image:url('{{ $himg }}')" @endif>
        @unless ($himg)🏨@endunless
        @if ($hotel->rating > 0)<em>★ {{ $hotel->rating }}</em>@endif
    </div>
    <b>{{ $hotel->name }}</b>
    @if ($hotel->address)<div class="mut">{{ $hotel->address }}</div>@endif
    <div class="mut">
        {{ $hotel->pivot->distance_km }} km dari lokasi,
        ±{{ max(1, round($hotel->pivot->distance_km * 12)) }} menit jalan
    </div>
    @if ($hotel->price > 0)
        <div class="pr">Rp {{ number_format($hotel->price, 0, ',', '.') }} <span>/ malam</span></div>
    @endif
    @if ($selectable ?? false)
        <label><input type="checkbox" name="hotels[]" value="{{ $hotel->id }}"> Simpan</label>
    @endif
    @isset($event)
        <div class="ota">
            <span class="mut">Lihat harga di</span>
            @foreach (['agoda' => 'Agoda', 'traveloka' => 'Traveloka', 'tiket' => 'Tiket.com'] as $key => $label)
                <a class="chip" target="_blank" rel="noopener"
                href="{{ route('hotel.go', ['hotel' => $hotel->id, 'ota' => $key, 'event' => $event->slug]) }}">{{ $label }}</a>
            @endforeach
        </div>
    @endisset
</div>
