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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booked_by');
            $table->string('email')->unique();
            $table->string('contact_number');
            $table->string('event_name');
            $table->string('event_venue');
            $table->date('booking_date');
            $table->time('time_start');
            $table->time('time_end');
            $table->string('purpose_of_event');
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
