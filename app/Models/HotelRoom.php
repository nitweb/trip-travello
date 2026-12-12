<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelRoom extends Model
{
    protected $guarded = [];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function title(): string
    {
        return $this->name ?: ucwords((string) $this->room_type) . ' Room';
    }

    public function facilityList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->facilities))));
    }

    // Per night price after hotel discount
    public function nightlyPrice(float $discount = 0): float
    {
        return round($this->price_per_night * (100 - $discount) / 100, 2);
    }

    public function maxPersons(): int
    {
        return $this->capacity + (int) $this->max_extra_guests;
    }

    // Per night price for a number of rooms; persons above the base capacity pay extra
    public function priceFor(int $persons, int $qty = 1, float $discount = 0): float
    {
        $extra = max($persons - $this->capacity * $qty, 0);

        return $this->nightlyPrice($discount) * $qty + $extra * (float) $this->extra_person_price;
    }
}
