<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivateCharter extends Model
{
    // Nama tabel (hapus kalau sudah sesuai plural default)
    protected $table = 'private_charters';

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

    public function privateCharters()
    {
        return $this->hasMany(DetailPrivateCharter::class, 'private_charter_id');
    }

    public function itineraryCharters()
    {
        return $this->hasMany(ItineraryCharter::class, 'private_charter_id');
    }

    public function includeCharters()
    {
        return $this->hasMany(IncludeCharter::class, 'private_charter_id');
    }

    public function bookings()
    {
        return $this->morphMany(TripBooking::class, 'tripable');
    }

}
