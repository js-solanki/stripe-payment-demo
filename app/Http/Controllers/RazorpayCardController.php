<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\RazorpayPaymentRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorpayCardController extends Controller
{
    /**
     * Demo product price: ₹500.00 = 50000 Paisa
     */
    private const PRODUCT_AMOUNT_PAISA = 50000;

    public function __construct(
        private RazorpayPaymentRepositoryInterface $paymentRepository
    ) {}

    /**
     * GET /checkout/card
     * Render the card checkout page.
     */
    public function showCheckout(): View
    {
        return view('razorpay.checkout-card', [
            'razorpayKeyId'  => config('services.razorpay.key_id'),
            'amountPaisa'    => self::PRODUCT_AMOUNT_PAISA,
            'amountDisplay'  => number_format(self::PRODUCT_AMOUNT_PAISA / 100, 2),
        ]);
    }

    /**
     * POST /checkout/card/order
     * Create a Razorpay Order server-side and return order details as JSON.
     * The frontend uses the order_id to open Razorpay Checkout.
     */
    public function createOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
        ]);

        try {
            // 1. Create Razorpay Order via repository
            $rzpOrder = $this->paymentRepository->createCardOrder(
                $validated['email'],
                $validated['name'],
                $validated['phone'],
                self::PRODUCT_AMOUNT_PAISA
            );

            // 2. Persist pending record locally
            $this->paymentRepository->createPendingOrder([
                'razorpay_order_id' => $rzpOrder->id,
                'amount'            => self::PRODUCT_AMOUNT_PAISA,
                'currency'          => 'inr',
                'status'            => 'pending',
                'payment_method'    => 'card',
                'customer_name'     => $validated['name'],
                'customer_email'    => $validated['email'],
                'customer_phone'    => $validated['phone'],
            ]);

            return response()->json([
                'order_id'      => $rzpOrder->id,
                'amount'        => $rzpOrder->amount,
                'currency'      => $rzpOrder->currency,
                'key_id'        => config('services.razorpay.key_id'),
                'customer_name' => $validated['name'],
                'customer_email'=> $validated['email'],
                'customer_phone'=> $validated['phone'],
            ]);

        } catch (\Exception $e) {
            Log::error('Razorpay Card Order creation failed', [
                'error' => $e->getMessage(),
                'email' => $validated['email'] ?? 'unknown',
            ]);

            return response()->json([
                'error' => 'Failed to initiate payment. Please try again.',
            ], 500);
        }
    }

    /**
     * POST /checkout/card/verify
     * Verify the payment signature after Razorpay Checkout completes.
     * Razorpay sends payment_id, order_id, and signature to the frontend,
     * which forwards them here for cryptographic verification.
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id'   => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature'  => ['required', 'string'],
        ]);

        try {
            // Cryptographic HMAC-SHA256 signature verification
            $generatedSignature = hash_hmac(
                'sha256',
                $validated['razorpay_order_id'] . '|' . $validated['razorpay_payment_id'],
                config('services.razorpay.key_secret')
            );

            if (! hash_equals($generatedSignature, $validated['razorpay_signature'])) {
                Log::warning('Razorpay signature verification failed (card)', [
                    'order_id'   => $validated['razorpay_order_id'],
                    'payment_id' => $validated['razorpay_payment_id'],
                ]);

                return response()->json(['error' => 'Payment signature verification failed.'], 400);
            }

            // Find and update local order
            $order = $this->paymentRepository->findByOrderId($validated['razorpay_order_id']);

            if (! $order) {
                Log::error('Razorpay: Local order not found after payment verification (card)', [
                    'order_id' => $validated['razorpay_order_id'],
                ]);
                return response()->json(['error' => 'Order not found.'], 404);
            }

            if ($order->isPaid()) {
                return response()->json(['success' => true, 'message' => 'Already paid.']);
            }

            $this->paymentRepository->markAsPaid($order, $validated['razorpay_payment_id']);

            return response()->json([
                'success'      => true,
                'redirect_url' => route('razorpay.success'),
            ]);

        } catch (\Exception $e) {
            Log::error('Razorpay card payment verification exception', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Verification error. Contact support.'], 500);
        }
    }

    /**
     * GET /payment/razorpay/success
     */
    public function showSuccess(): View
    {
        return view('razorpay.success');
    }
}
