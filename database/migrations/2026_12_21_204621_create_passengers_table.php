<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('flight_id')->constrained('flights')->restrictOnDelete(); // copy of booking's flight, for the seat rule

            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();            // children may have none
            $table->string('phone')->nullable();
            $table->string('type')->default('adult');       // adult | child | infant
            $table->date('date_of_birth')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('ticket_number', 20)->nullable()->unique();
            $table->string('gender', 10)->nullable();

            $table->string('seat_number', 5)->nullable();   // 3A
            $table->boolean('extra_baggage')->default(false);
            $table->decimal('extra_baggage_fee', 10, 2)->default(0);
            $table->boolean('special_assistance')->default(false);
            $table->dateTime('checked_in_at')->nullable();
            $table->timestamps();

            // one seat per flight, can never be double-booked (several NULLs are allowed)
            $table->unique(['flight_id', 'seat_number'], 'passengers_flight_seat_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passengers');
    }
};
