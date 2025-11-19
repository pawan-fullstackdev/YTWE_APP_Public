<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SubscriptionOrder;
use App\Services\Payments\RazorpayService;
use App\Services\RazorpayPaymentProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RazorpayWebhookController extends Controller
{
    public function __construct(
        private readonly RazorpayService $razorpayService,
        private readonly RazorpayPaymentProcessor $paymentProcessor
    ) {
    }

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');

        if (!$signature) {
            return response()->json(['message' => 'Signature missing'], Response::HTTP_BAD_REQUEST);
        }

        try {
            $this->razorpayService->verifyWebhookSignature($payload, $signature);
        } catch (\Throwable $exception) {
            Log::warning('Razorpay webhook signature verification failed', [
                'error' => $exception->getMessage(),
            ]);

            return response()->json(['message' => 'Invalid signature'], Response::HTTP_FORBIDDEN);
        }

        $data = json_decode($payload, true);

        if (!$data || empty($data['event'])) {
            return response()->json(['message' => 'Invalid payload'], Response::HTTP_BAD_REQUEST);
        }

        $event = $data['event'];
        $payloadData = $data['payload'] ?? [];

        if ($event === 'payment.captured') {
            $paymentEntity = $payloadData['payment']['entity'] ?? null;

            if (!$paymentEntity) {
                return response()->json(['message' => 'No payment payload'], Response::HTTP_BAD_REQUEST);
            }

            $paymentId = $paymentEntity['id'] ?? null;
            $orderId = $paymentEntity['order_id'] ?? null;

            if (!$paymentId || !$orderId) {
                return response()->json(['message' => 'Missing payment identifiers'], Response::HTTP_BAD_REQUEST);
            }

            $order = SubscriptionOrder::where('razorpay_order_id', $orderId)->first();

            if (!$order) {
                Log::warning('Payment captured for unknown order', compact('paymentId', 'orderId'));

                return response()->json(['message' => 'Order not tracked'], Response::HTTP_ACCEPTED);
            }

            $existingPayment = Payment::where('razorpay_payment_id', $paymentId)->first();

            if ($existingPayment && $existingPayment->status === Payment::STATUS_CAPTURED) {
                return response()->json(['message' => 'Payment already processed'], Response::HTTP_OK);
            }

            $subscription = $this->paymentProcessor->finalize($order, $paymentEntity, $signature);

            if (!$subscription) {
                Log::error('Failed to activate subscription from webhook', compact('paymentId', 'orderId'));

                return response()->json(['message' => 'Activation failed'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            return response()->json(['message' => 'Payment processed'], Response::HTTP_OK);
        }

        if ($event === 'payment.failed') {
            $paymentEntity = $payloadData['payment']['entity'] ?? null;

            if (!$paymentEntity) {
                return response()->json(['message' => 'No payment payload'], Response::HTTP_BAD_REQUEST);
            }

            $orderId = $paymentEntity['order_id'] ?? null;

            if (!$orderId) {
                return response()->json(['message' => 'Missing order identifier'], Response::HTTP_BAD_REQUEST);
            }

            $order = SubscriptionOrder::where('razorpay_order_id', $orderId)->first();

            if (!$order) {
                Log::warning('Payment failed for unknown order', ['order_id' => $orderId, 'payload' => $paymentEntity]);
                return response()->json(['message' => 'Order not tracked'], Response::HTTP_ACCEPTED);
            }

            $this->paymentProcessor->recordFailure($order, $paymentEntity, $signature);

            return response()->json(['message' => 'Failure recorded'], Response::HTTP_OK);
        }

        return response()->json(['message' => 'Event ignored'], Response::HTTP_ACCEPTED);
    }
}
