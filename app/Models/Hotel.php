<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $guarded = [];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function rooms()
    {
        return $this->hasMany(HotelRoom::class);
    }

    // Main image followed by gallery images
    public function photos(): array
    {
        $photos = array_values(array_filter(array_merge([$this->image], $this->gallery ?? [])));

        return $photos ?: ['frontend/images/bread-bg.jpg'];
    }

    public function amenityList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->amenities))));
    }

    public function discountPercent(): float
    {
        return min(max((float) $this->discount_price, 0), 100);
    }
}
