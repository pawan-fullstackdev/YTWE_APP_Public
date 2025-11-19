<?php

namespace App\Services\Payments;

use Razorpay\Api\Api;

class RazorpayService
{
    public function __construct(
        private readonly Api $api
    ) {
    }

    public static function make(): self
    {
        $key = config('services.razorpay.key_id');
        $secret = config('services.razorpay.key_secret');

        return new self(new Api($key, $secret));
    }

    public function createOrder(array $data): array
    {
        return $this->api->order->create($data)->toArray();
    }

    public function fetchPayment(string $paymentId): array
    {
        return $this->api->payment->fetch($paymentId)->toArray();
    }

    public function fetchOrder(string $orderId): array
    {
        return $this->api->order->fetch($orderId)->toArray();
    }

    public function fetchOrderPayments(string $orderId): array
    {
        return $this->api->order->payments($orderId)->toArray();
    }

    public function verifySignature(array $attributes, ?string $secret = null): bool
    {
        $secret ??= config('services.razorpay.key_secret');

        $this->api->utility->verifyPaymentSignature($attributes, $secret);

        return true;
    }

    public function verifyWebhookSignature(string $payload, string $signature, ?string $secret = null): bool
    {
        $secret ??= config('services.razorpay.webhook_secret');
        $this->api->utility->verifyWebhookSignature($payload, $signature, $secret);

        return true;
    }
}
