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
        Schema::create('razorpay_orders', function (Blueprint $table) {
            $table->id();

            // Razorpay Order ID (order_XXXXX) — created before showing checkout
            $table->string('razorpay_order_id')->unique()->nullable();

            // Razorpay Payment ID (pay_XXXXX) — populated after payment.captured webhook
            $table->string('razorpay_payment_id')->unique()->nullable();

            // Amount in Paisa (e.g., 50000 = ₹500.00)
            $table->unsignedInteger('amount');

            // Always 'inr' for Razorpay India
            $table->string('currency', 3)->default('inr');

            // pending → paid | failed
            $table->string('status')->default('pending');

            // card | upi
            $table->string('payment_method')->default('card');

            $table->string('customer_name')->nullable();
            $table->string('customer_email');
            $table->string('customer_phone')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('razorpay_orders');
    }
};
