<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    // Nama tabel (opsional, kalau nama tabel bukan plural default)
    protected $table = 'landing_pages';

    // Primary key
    protected $primaryKey = 'id';

    // Tipe primary key
    protected $keyType = 'int';

    // Auto increment
    public $incrementing = true;

    // Aktifkan timestamps (created_at & updated_at)
    public $timestamps = true;

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'hero',
        'title',
        'sub_title',
    ];

    public function openTrips()
    {
        return $this->hasMany(OpenTrip::class, 'landing_page_id');
    }

    public function privateCharters()
    {
        return $this->hasMany(PrivateCharter::class, 'landing_page_id');
    }
}
