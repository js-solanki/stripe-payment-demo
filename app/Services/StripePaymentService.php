<?php

namespace App\Services;

use Stripe\StripeClient;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\Log;

class StripePaymentService
{
    private StripeClient $stripe;
    private OrderRepository $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
        $this->orderRepository = $orderRepository;
    }

    public function createPaymentIntent(string $email, int $amount, string $currency)
    {
        $paymentIntent = $this->stripe->paymentIntents->create([
            'amount' => $amount,
            'currency' => $currency,
            'automatic_payment_methods' => ['enabled' => true],
            'receipt_email' => $email,
            'metadata' => [
                'customer_email' => $email,
            ],
        ]);

        $this->orderRepository->create([
            'transaction_id' => $paymentIntent->id,
            'amount' => $amount,
            'currency' => $currency,
            'status' => 'pending',
            'customer_email' => $email,
        ]);

        Log::info('PaymentIntent created', [
            'payment_intent_id' => $paymentIntent->id,
        ]);

        return $paymentIntent;
    }

    public function handleSuccess(object $paymentIntent): void
    {
        $order = $this->orderRepository->findByTransactionId($paymentIntent->id);

        if (! $order) {
            Log::error('Order not found', ['transaction_id' => $paymentIntent->id]);
            return;
        }

        if ($order->isPaid()) {
            Log::info('Already paid (idempotent)', ['order_id' => $order->id]);
            return;
        }

        $this->orderRepository->markAsPaid($order);
    }

    public function handleFailure(object $paymentIntent): void
    {
        $order = $this->orderRepository->findByTransactionId($paymentIntent->id);

        if (! $order) {
            Log::warning('Order not found for failure', ['transaction_id' => $paymentIntent->id]);
            return;
        }

        $this->orderRepository->markAsFailed($order);
    }
}
