<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'showtime_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'total_seats',
        'total_price',
        'payment_method',
        'payment_status',
    ];

    protected $casts = [
        'total_price' => 'float',
    ];

    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seats()
    {
        return $this->hasMany(BookingSeat::class);
    }
}
