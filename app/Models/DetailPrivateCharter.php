<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPrivateCharter extends Model
{
    // Nama tabel (hapus kalau sudah sesuai plural default)
    protected $table = 'detail_private_charters';

    // Primary key
    protected $primaryKey = 'id';

    // Auto increment
    public $incrementing = true;

    // Timestamps aktif
    public $timestamps = true;

    // Kolom yang bisa diisi
    protected $fillable = [
        'private_charter_id',
        'image',
    ];

    /**
     * Relasi ke LandingPage
     */
    public function privateCharter()
    {
        return $this->belongsTo(PrivateCharter::class, 'private_charter_id');
    }
}
