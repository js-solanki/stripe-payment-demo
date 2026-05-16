<?php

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
