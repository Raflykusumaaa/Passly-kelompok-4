<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'items' => 'array',
        'saved_hotels' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}