<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 
        'guest_name',
        'guest_email',
        'guest_phone',
        'room_type',
        'check_in_date',
        'check_out_date',
        'guests_count',
        'booking_status',
        'special_request',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
