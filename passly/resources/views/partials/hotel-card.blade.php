<div class="card s">
    <div class="hot">🏨<em>★ {{ $hotel->rating }}</em></div>
    <b>{{ $hotel->name }}</b>
    <div class="mut">
        {{ $hotel->pivot->distance_km }} km dari lokasi,
        ±{{ max(1, round($hotel->pivot->distance_km * 12)) }} menit jalan
    </div>
    <div class="pr">Rp {{ number_format($hotel->price, 0, ',', '.') }} <span>/ malam</span></div>
    @if ($selectable ?? false)
        <label><input type="checkbox" name="hotels[]" value="{{ $hotel->id }}"> Simpan</label>
    @endif
</div>