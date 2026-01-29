<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncludeTrip extends Model
{
      // Primary key
      protected $primaryKey = 'id';

      // Auto increment
      public $incrementing = true;

      // Timestamps aktif
      public $timestamps = true;

      // Kolom yang bisa diisi
      protected $fillable = [
          'open_trip_id',
          'text',
      ];

      /**
       * Relasi ke LandingPage
       */
      public function openTrips()
      {
          return $this->belongsTo(OpenTrip::class, 'open_trip_id');
      }
}
