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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Stripe PaymentIntent ID — populated after payment_intent.succeeded
            $table->string('transaction_id')->unique()->nullable();

            // Amount in cents (e.g., 2999 = $29.99) — Stripe best practice
            $table->unsignedInteger('amount');

            // ISO 4217 currency code
            $table->string('currency', 3)->default('usd');

            // Order lifecycle: pending → paid | failed
            $table->string('status')->default('pending');

            // Customer-provided email at checkout
            $table->string('customer_email');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
