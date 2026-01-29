<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TripBooking extends Model
{
    protected $fillable = [
        'tripable_id',
        'user_id',
        'tripable_type',
        'booking_code',
        'tourist_type',
        'name',
        'nationality',
        'passport_number',
        'birth_date',
        'trip_date',
        'gender',
        'status',
        'total_pax',
        'email',
        'phone',
        'additional_message',
        'include_ticket',
    ];

    public function tripable()
    {
        return $this->morphTo();
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // ✅ belongsTo User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
