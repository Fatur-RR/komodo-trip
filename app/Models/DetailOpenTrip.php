<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOpenTrip extends Model
{
    // Nama tabel (hapus kalau sudah sesuai plural default)
    protected $table = 'detail_open_trips';

    // Primary key
    protected $primaryKey = 'id';

    // Auto increment
    public $incrementing = true;

    // Timestamps aktif
    public $timestamps = true;

    // Kolom yang bisa diisi
    protected $fillable = [
        'open_trip_id',
        'image',
    ];

    /**
     * Relasi ke LandingPage
     */
    public function openTrips()
    {
        return $this->belongsTo(OpenTrip::class, 'open_trip_id');
    }
}
