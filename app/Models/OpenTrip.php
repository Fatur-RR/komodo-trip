<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpenTrip extends Model
{
    // Nama tabel (hapus kalau sudah sesuai plural default)
    protected $table = 'open_trips';

    // Primary key
    protected $primaryKey = 'id';

    // Auto increment
    public $incrementing = true;

    // Timestamps aktif
    public $timestamps = true;

    // Kolom yang bisa diisi
    protected $fillable = [
        'landing_page_id',
        'image',
        'title',
        'boat_name',
        'boat_code',
        'pax_capacity',
        'destination_capacity',
        'price',
        'ticket_price',
    ];

    /**
     * Relasi ke LandingPage
     */
    public function landingPage()
    {
        return $this->belongsTo(LandingPage::class, 'landing_page_id');
    }

    public function openTrips()
    {
        return $this->hasMany(DetailOpenTrip::class, 'open_trip_id');
    }

    public function itineraryTrips()
    {
        return $this->hasMany(ItineraryTrip::class, 'open_trip_id');
    }

    public function includeTrips()
    {
        return $this->hasMany(IncludeTrip::class, 'open_trip_id');
    }

    public function bookings()
    {
        return $this->morphMany(TripBooking::class, 'tripable');
    }

}
