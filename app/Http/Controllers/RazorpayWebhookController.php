<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\RazorpayPaymentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RazorpayWebhookController extends Controller
{
    public function __construct(
        private RazorpayPaymentRepositoryInterface $paymentRepository
    ) {}

    /**
     * POST /razorpay/webhook
     *
     * Receives Razorpay webhook events.
     * Verifies the X-Razorpay-Signature header using HMAC-SHA256.
     * Handles payment.captured and payment.failed events.
     */
    public function handle(Request $request): \Illuminate\Http\Response
    {
        $payload   = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $secret    = config('services.razorpay.webhook_secret');

        // 1. Verify webhook signature
        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        if (! hash_equals($expectedSignature, $signature ?? '')) {
            Log::warning('Razorpay webhook signature mismatch', [
                'ip' => $request->ip(),
            ]);
            return response('Invalid signature', 400);
        }

        // 2. Decode payload
        $event = json_decode($payload, true);

        if (! isset($event['event'])) {
            return response('Malformed event', 400);
        }

        Log::info('Razorpay webhook received', ['event' => $event['event']]);

        try {
            switch ($event['event']) {

                case 'payment.captured':
                    $this->handlePaymentCaptured($event['payload']['payment']['entity']);
                    break;

                case 'payment.failed':
                    $this->handlePaymentFailed($event['payload']['payment']['entity']);
                    break;

                default:
                    Log::info('Razorpay webhook: unhandled event', ['type' => $event['event']]);
                    break;
            }

        } catch (\Exception $e) {
            Log::error('Razorpay webhook handler exception', [
                'event' => $event['event'] ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Return 500 so Razorpay retries delivery
            return response('Handler error', 500);
        }

        return response('OK', 200);
    }

    private function handlePaymentCaptured(array $payment): void
    {
        $orderId   = $payment['order_id'];
        $paymentId = $payment['id'];

        $order = $this->paymentRepository->findByOrderId($orderId);

        if (! $order) {
            Log::error('Razorpay webhook: Order not found for captured payment', [
                'order_id'   => $orderId,
                'payment_id' => $paymentId,
            ]);
            return;
        }

        if ($order->isPaid()) {
            Log::info('Razorpay webhook: Idempotent — order already paid', [
                'order_id' => $order->id,
            ]);
            return;
        }

        $this->paymentRepository->markAsPaid($order, $paymentId);

        Log::info('Razorpay webhook: Order marked as paid', [
            'local_order_id'     => $order->id,
            'razorpay_order_id'  => $orderId,
            'razorpay_payment_id'=> $paymentId,
            'method'             => $payment['method'] ?? 'unknown',
        ]);
    }

    private function handlePaymentFailed(array $payment): void
    {
        $orderId = $payment['order_id'] ?? null;

        if (! $orderId) {
            return;
        }

        $order = $this->paymentRepository->findByOrderId($orderId);

        if ($order) {
            $this->paymentRepository->markAsFailed($order);

            Log::warning('Razorpay webhook: Order marked as failed', [
                'local_order_id'    => $order->id,
                'razorpay_order_id' => $orderId,
                'error_description' => $payment['error_description'] ?? 'unknown',
            ]);
        }
    }
}
