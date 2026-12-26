<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Airport extends Model
{
    protected $guarded = [];

    public function departures(): HasMany
    {
        return $this->hasMany(Flight::class, 'origin_airport_id');
    }

    public function arrivals(): HasMany
    {
        return $this->hasMany(Flight::class, 'destination_airport_id');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image ? asset( $this->image) : null);
    }
}