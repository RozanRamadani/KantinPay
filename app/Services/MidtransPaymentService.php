<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransPaymentService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key')) && filled(config('services.midtrans.client_key'));
    }

    public function configure(): void
    {
        MidtransConfig::$serverKey = (string) config('services.midtrans.server_key');
        MidtransConfig::$clientKey = (string) config('services.midtrans.client_key');
        MidtransConfig::$isProduction = (bool) config('services.midtrans.is_production');
        MidtransConfig::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        MidtransConfig::$is3ds = (bool) config('services.midtrans.is_3ds');
    }

    public function createSnapToken(Order $order, string $method): string
    {
        $this->configure();

        $payload = $this->buildSnapPayload($order, $method);

        return Snap::getSnapToken($payload);
    }

    public function syncOrderStatus(Order $order): ?Order
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $this->configure();

        try {
            $transaction = (array) Transaction::status($order->order_number);

            return $this->markOrderFromNotification($transaction);
        } catch (\Throwable $th) {
            report($th);

            return null;
        }
    }

    public function markOrderFromNotification(array $notification): ?Order
    {
        $orderId = Arr::get($notification, 'order_id');
        $transactionStatus = Arr::get($notification, 'transaction_status');
        $paymentType = Arr::get($notification, 'payment_type');
        $transactionId = Arr::get($notification, 'transaction_id');

        if (! $orderId) {
            return null;
        }

        $order = Order::query()->where('order_number', $orderId)->first();

        if (! $order) {
            return null;
        }

        if (in_array($transactionStatus, ['settlement', 'capture'], true)) {
            $order->update([
                'payment_status' => 'paid',
                'payment_method' => 'midtrans-' . ($paymentType ?: 'unknown'),
                'payment_reference' => $transactionId ?: ('MIDTRANS-' . Str::upper(Str::random(8))),
                'paid_at' => now(),
            ]);

            return $order;
        }

        if (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
            $order->update([
                'payment_status' => 'failed',
                'payment_method' => 'midtrans-' . ($paymentType ?: 'unknown'),
                'payment_reference' => $transactionId ?: ('MIDTRANS-' . Str::upper(Str::random(8))),
            ]);
        }

        return $order;
    }

    public function buildSnapPayload(Order $order, string $method): array
    {
        $enabledPayments = match ($method) {
            'va' => ['bank_transfer'],
            'qris' => ['qris', 'gopay', 'shopeepay', 'other_qris'],
            default => ['bank_transfer', 'qris', 'gopay'],
        };

        return [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'enabled_payments' => $enabledPayments,
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
            ],
            'item_details' => $order->items->map(fn ($item) => [
                'id' => (string) $item->menu_id ?: $item->product_name,
                'price' => (int) $item->price,
                'quantity' => (int) $item->qty,
                'name' => $item->product_name,
            ])->values()->all(),
        ];
    }
}
