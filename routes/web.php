<?php

use App\Http\Controllers\RazorpayCardController;
use App\Http\Controllers\RazorpayUpiController;
use App\Http\Controllers\RazorpayWebhookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripePaymentController;

Route::get('/', function () {
    return view('welcome');
});

// Checkout flow
Route::get('/checkout', [StripePaymentController::class, 'showCheckout'])
    ->name('checkout.show');

Route::post('/checkout', [StripePaymentController::class, 'processPayment'])
    ->name('checkout.process');

// Post-payment confirmation
Route::get('/payment/success', [StripePaymentController::class, 'showSuccess'])
    ->name('payment.success');

// Stripe webhook receiver — CSRF excluded in bootstrap/app.php
Route::post('/stripe/webhook', [StripePaymentController::class, 'handleWebhook'])
    ->name('stripe.webhook');

/*
|--------------------------------------------------------------------------
| Razorpay — Card Payment Routes
|--------------------------------------------------------------------------
*/
Route::get('/checkout/card', [RazorpayCardController::class, 'showCheckout'])
    ->name('razorpay.card.checkout');

Route::post('/checkout/card/order', [RazorpayCardController::class, 'createOrder'])
    ->name('razorpay.card.order');

Route::post('/checkout/card/verify', [RazorpayCardController::class, 'verifyPayment'])
    ->name('razorpay.card.verify');

Route::get('/payment/razorpay/success', [RazorpayCardController::class, 'showSuccess'])
    ->name('razorpay.success');

/*
|--------------------------------------------------------------------------
| Razorpay — UPI Payment Routes
|--------------------------------------------------------------------------
*/
Route::get('/checkout/upi', [RazorpayUpiController::class, 'showUpiCheckout'])
    ->name('razorpay.upi.checkout');

Route::post('/checkout/upi/order', [RazorpayUpiController::class, 'createUpiOrder'])
    ->name('razorpay.upi.order');

Route::post('/checkout/upi/verify', [RazorpayUpiController::class, 'verifyUpiPayment'])
    ->name('razorpay.upi.verify');

/*
|--------------------------------------------------------------------------
| Razorpay — Webhook (CSRF excluded in bootstrap/app.php)
|--------------------------------------------------------------------------
*/
Route::post('/razorpay/webhook', [RazorpayWebhookController::class, 'handle'])
    ->name('razorpay.webhook');
