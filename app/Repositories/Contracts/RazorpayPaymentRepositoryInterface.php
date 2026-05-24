<?php

namespace App\Repositories\Contracts;

use App\Models\RazorpayOrder;

interface RazorpayPaymentRepositoryInterface
{
    /**
     * Create a Razorpay Order (server-side) for card payments.
     * Returns the Razorpay Order object with id and amount.
     *
     * @param  string  $email
     * @param  string  $name
     * @param  string  $phone
     * @param  int     $amountInPaisa
     * @return object  Razorpay Order API response
     */
    public function createCardOrder(
        string $email,
        string $name,
        string $phone,
        int $amountInPaisa
    ): object;

    /**
     * Create a Razorpay Order for UPI payments.
     * UPI requires method enforcement via the order's payment method options.
     *
     * @param  string  $email
     * @param  string  $name
     * @param  string  $phone
     * @param  int     $amountInPaisa
     * @return object  Razorpay Order API response
     */
    public function createUpiOrder(
        string $email,
        string $name,
        string $phone,
        int $amountInPaisa
    ): object;

    /**
     * Persist a pending order record to the local database.
     *
     * @param  array  $data
     * @return RazorpayOrder
     */
    public function createPendingOrder(array $data): RazorpayOrder;

    /**
     * Find a local order by Razorpay Order ID.
     *
     * @param  string  $razorpayOrderId
     * @return RazorpayOrder|null
     */
    public function findByOrderId(string $razorpayOrderId): ?RazorpayOrder;

    /**
     * Mark an order as paid and record the Razorpay Payment ID.
     *
     * @param  RazorpayOrder  $order
     * @param  string         $paymentId
     * @return void
     */
    public function markAsPaid(RazorpayOrder $order, string $paymentId): void;

    /**
     * Mark an order as failed.
     *
     * @param  RazorpayOrder  $order
     * @return void
     */
    public function markAsFailed(RazorpayOrder $order): void;
}
