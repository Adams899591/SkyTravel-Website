<?php

// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration
// {
//     /**
//      * Run the migrations.
//      */
//     public function up(): void
//     {
//         Schema::create('bookings', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('bookings');
//     }
// };


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_ref', 20)->unique();     // SV12345678
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();   // who booked
            $table->foreignId('flight_id')->constrained('flights')->restrictOnDelete();

            $table->string('cabin_class')->default('economy');       // economy | business

            // money (USD)
            $table->decimal('base_fare', 10, 2);
            $table->decimal('taxes_fees', 10, 2)->default(0);
            $table->decimal('extras_total', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);

            $table->string('status')->default('pending');            // pending|confirmed|completed|cancelled
            $table->dateTime('expires_at')->nullable();              // pending bookings hold seats until this time
            $table->dateTime('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->unsignedBigInteger('rescheduled_from_id')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        // self-reference added after the table exists
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('rescheduled_from_id')->references('id')->on('bookings')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};