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
//         Schema::create('payments', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('payments');
//     }
// };



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->restrictOnDelete();

            $table->string('reference')->unique();           // Paystack reference
            $table->string('channel')->nullable();           // card | bank_transfer | ussd ...

            $table->decimal('amount', 10, 2);                // USD, what the customer sees
            $table->string('currency', 3)->default('USD');
            $table->decimal('charged_amount', 14, 2)->nullable();   // NGN sent to Paystack
            $table->string('charged_currency', 3)->default('NGN');
            $table->decimal('exchange_rate', 12, 4)->nullable();    // USD -> NGN used at checkout

            $table->string('status')->default('pending')->index();  // pending|success|failed|refunded
            $table->dateTime('paid_at')->nullable();
            $table->string('gateway_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};