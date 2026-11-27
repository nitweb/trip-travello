<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function flightBookings()
    {
        return $this->hasMany(FlightBooking::class, 'user_id');
    }

    public function hotelBookings()
    {
        return $this->hasMany(HotelBooking::class, 'user_id');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->thumbnail && is_file(public_path($this->thumbnail))) {
            return asset($this->thumbnail);
        }
        return 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#eef0f5"/><circle cx="50" cy="38" r="18" fill="#b8bfcc"/><path d="M16 90c4-20 18-30 34-30s30 10 34 30z" fill="#b8bfcc"/></svg>');
    }
}
