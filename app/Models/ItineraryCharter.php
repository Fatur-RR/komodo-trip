<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItineraryCharter extends Model
{
    // Primary key
    protected $primaryKey = 'id';

    // Auto increment
    public $incrementing = true;

    // Timestamps aktif
    public $timestamps = true;

    // Kolom yang bisa diisi
    protected $fillable = [
        'private_charter_id',
        'text',
    ];

    /**
     * Relasi ke LandingPage
     */
    public function privateCharters()
    {
        return $this->belongsTo(PrivateCharter::class, 'private_charter_id');
    }
}
