<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'tickets' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
        'hotels_synced_at' => 'datetime',
    ];

    public function getMinPriceAttribute(): int
    {
        return (int) collect($this->tickets)->min('price');
    }

    public function getIconAttribute(): string
    {
        return [
            'Olahraga' => '🏃', 'Pameran' => '🖼️', 'Bazar' => '🛍️',
            'Musik' => '🎵', 'Seminar' => '🎤',
        ][$this->category] ?? '🎫';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class)
            ->withPivot('distance_km')
            ->orderBy('event_hotel.distance_km');
    }
}


