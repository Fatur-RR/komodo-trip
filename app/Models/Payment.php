<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'trip_booking_id',
        'external_id',
        'xendit_id',
        'amount',
        'status',
        'invoice_url',
        'paid_at',
    ];

    public function booking()
    {
        return $this->belongsTo(TripBooking::class);
    }

}

