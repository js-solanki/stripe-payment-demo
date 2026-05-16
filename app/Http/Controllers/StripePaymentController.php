<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use App\Services\StripePaymentService;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripePaymentController extends Controller
{
    private const PRODUCT_AMOUNT = 2999;
    private const CURRENCY = 'usd';

    public function __construct(
        private StripePaymentService $paymentService
    ) {}

    public function showCheckout(): View
    {
        return view('checkout', [
            'stripeKey'     => config('services.stripe.key'),
            'amount'        => self::PRODUCT_AMOUNT,
            'amountDisplay' => number_format(self::PRODUCT_AMOUNT / 100, 2),
            'currency'      => strtoupper(self::CURRENCY),
        ]);
    }

    public function processPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:254'],
        ]);

        try {
            $paymentIntent = $this->paymentService->createPaymentIntent(
                $validated['email'],
                self::PRODUCT_AMOUNT,
                self::CURRENCY
            );

            return response()->json([
                'client_secret' => $paymentIntent->client_secret,
            ]);

        } catch (ApiErrorException $e) {
            Log::error('Stripe API error', ['message' => $e->getMessage()]);

            return response()->json([
                'error' => 'Payment error occurred.',
            ], 500);
        }
    }

    public function showSuccess(): View
    {
        return view('success');
    }

    public function handleWebhook(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (UnexpectedValueException) {
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException) {
            return response('Invalid signature', 400);
        }

        try {
            switch ($event->type) {

                case 'payment_intent.succeeded':
                    $this->paymentService->handleSuccess($event->data->object);
                    break;

                case 'payment_intent.payment_failed':
                    $this->paymentService->handleFailure($event->data->object);
                    break;

                default:
                    Log::info('Unhandled event', ['type' => $event->type]);
            }

        } catch (\Exception $e) {
            Log::error('Webhook error', ['error' => $e->getMessage()]);
            return response('Webhook error', 500);
        }

        return response('Webhook handled', 200);
    }
}
