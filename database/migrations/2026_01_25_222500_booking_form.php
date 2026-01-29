<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trip_bookings', function (Blueprint $table) {
            $table->id();

            $table->morphs('tripable');
            // tripable_id & tripable_type

            $table->string('tourist_type');
            $table->string('name');
            $table->string('nationality');
            $table->string('passport_number')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->unsignedInteger('total_pax');
            $table->string('email');
            $table->string('phone');
            $table->text('additional_message')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_bookings');
    }
};
