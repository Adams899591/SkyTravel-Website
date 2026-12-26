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
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airline_id')->constrained('airlines')->restrictOnDelete();
            $table->foreignId('origin_airport_id')->constrained('airports')->restrictOnDelete();
            $table->foreignId('destination_airport_id')->constrained('airports')->restrictOnDelete();

            $table->string('flight_number', 10);             // EK783
            $table->dateTime('departure_at');                // store in UTC
            $table->dateTime('arrival_at');                  // store in UTC
            $table->unsignedTinyInteger('stops')->default(0);        // 0 = Non-Stop
            $table->unsignedSmallInteger('baggage_kg')->default(30);
            $table->string('arrival_terminal')->nullable();

            $table->string('terminal', 10)->nullable();
            $table->string('gate', 10)->nullable();
            $table->dateTime('boarding_at')->nullable();
            $table->string('status')->default('scheduled')->index(); // scheduled|on_time|delayed|boarding|departed|arrived|cancelled
            $table->unsignedSmallInteger('delay_minutes')->default(0);

            // aircraft + seat layout
            $table->string('aircraft_model')->nullable();            // Airbus A320
            $table->unsignedTinyInteger('seat_rows')->default(30);
            $table->string('seat_columns', 20)->default('ABC DEF');
            $table->unsignedTinyInteger('business_rows')->default(0); // first N rows are Business

            // prices (USD)
            $table->decimal('economy_price', 10, 2);
            $table->decimal('business_price', 10, 2)->nullable();
            $table->decimal('taxes_fees', 10, 2)->default(0);

            $table->json('amenities')->nullable();           // ["seating","meals","wifi","entertainment","baggage"]
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['flight_number', 'departure_at'], 'flights_number_departure_unique');
            $table->index(['origin_airport_id', 'destination_airport_id', 'departure_at'], 'flights_search_index');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
