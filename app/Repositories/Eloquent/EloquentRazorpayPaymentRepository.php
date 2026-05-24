<?php

namespace App\Repositories\Eloquent;

use App\Models\RazorpayOrder;
use App\Repositories\Contracts\RazorpayPaymentRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class EloquentRazorpayPaymentRepository implements RazorpayPaymentRepositoryInterface
{
    private Api $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(
            config('services.razorpay.key_id'),
            config('services.razorpay.key_secret')
        );
    }

    /**
     * Create a Razorpay Order for card payments.
     * All Razorpay payments (card, UPI, etc.) require a server-side Order first.
     */
    public function createCardOrder(
        string $email,
        string $name,
        string $phone,
        int $amountInPaisa
    ): object {
        $order = $this->razorpay->order->create([
            'amount'          => $amountInPaisa,
            'currency'        => 'INR',
            'receipt'         => 'rcpt_card_' . uniqid(),
            'payment_capture' => 1, // Auto-capture after authorization
            'notes'           => [
                'customer_email' => $email,
                'customer_name'  => $name,
                'customer_phone' => $phone,
                'payment_method' => 'card',
            ],
        ]);

        Log::info('Razorpay Card Order created', [
            'order_id' => $order->id,
            'email'    => $email,
            'amount'   => $amountInPaisa,
        ]);

        return $order;
    }

    /**
     * Create a Razorpay Order specifically for UPI payments.
     * The method restriction is applied at Checkout.js options level,
     * not the Order API — the Order itself is currency/amount only.
     */
    public function createUpiOrder(
        string $email,
        string $name,
        string $phone,
        int $amountInPaisa
    ): object {
        $order = $this->razorpay->order->create([
            'amount'          => $amountInPaisa,
            'currency'        => 'INR',
            'receipt'         => 'rcpt_upi_' . uniqid(),
            'payment_capture' => 1,
            'notes'           => [
                'customer_email' => $email,
                'customer_name'  => $name,
                'customer_phone' => $phone,
                'payment_method' => 'upi',
            ],
        ]);

        Log::info('Razorpay UPI Order created', [
            'order_id' => $order->id,
            'email'    => $email,
            'amount'   => $amountInPaisa,
        ]);

        return $order;
    }

    /**
     * Persist a pending order to local database before checkout.
     */
    public function createPendingOrder(array $data): RazorpayOrder
    {
        return RazorpayOrder::create($data);
    }

    /**
     * Find a local order by Razorpay Order ID.
     */
    public function findByOrderId(string $razorpayOrderId): ?RazorpayOrder
    {
        return RazorpayOrder::where('razorpay_order_id', $razorpayOrderId)->first();
    }

    /**
     * Mark order as paid and store the Razorpay Payment ID.
     */
    public function markAsPaid(RazorpayOrder $order, string $paymentId): void
    {
        $order->update([
            'status'              => 'paid',
            'razorpay_payment_id' => $paymentId,
        ]);

        Log::info('Razorpay order marked as paid', [
            'order_id'   => $order->id,
            'payment_id' => $paymentId,
        ]);
    }

    /**
     * Mark order as failed.
     */
    public function markAsFailed(RazorpayOrder $order): void
    {
        $order->update(['status' => 'failed']);

        Log::warning('Razorpay order marked as failed', [
            'order_id' => $order->id,
        ]);
    }
}
