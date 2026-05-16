<?php

namespace App\Repositories;

use App\Models\Order;

class OrderRepository
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function findByTransactionId(string $transactionId): ?Order
    {
        return Order::where('transaction_id', $transactionId)->first();
    }

    public function markAsPaid(Order $order): bool
    {
        return $order->update(['status' => 'paid']);
    }

    public function markAsFailed(Order $order): bool
    {
        return $order->update(['status' => 'failed']);
    }
}
