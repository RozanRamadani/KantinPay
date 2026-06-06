<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class OrderRealtimeService
{
    /**
     * Cache TTL in seconds.
     */
    private const CACHE_TTL = 60;

    /**
     * Version cache TTL (long-lived).
     */
    private const VERSION_TTL = 3600;

    /**
     * Get all active (non-SELESAI) orders for realtime display (Kitchen).
     * Uses cache to avoid heavy DB queries every SSE tick.
     */
    public function getRealtimeOrders(): Collection
    {
        return Cache::remember('sse:orders:active', self::CACHE_TTL, function () {
            return Order::query()
                ->select(['id', 'order_number', 'vendor_id', 'user_id', 'customer_name', 'order_status', 'total', 'created_at', 'updated_at'])
                ->with([
                    'vendor:id,name',
                    'items:id,order_id,product_name,qty,price',
                ])
                ->where('payment_status', 'paid')
                ->whereIn('order_status', ['PENDING', 'DIPROSES', 'SIAP_DIAMBIL'])
                ->latest()
                ->get();
        });
    }

    /**
     * Get orders that are ready to be picked up (for canteen display).
     */
    public function getReadyOrders(): Collection
    {
        return Cache::remember('sse:orders:ready', self::CACHE_TTL, function () {
            return Order::query()
                ->select(['id', 'order_number', 'vendor_id', 'customer_name', 'order_status'])
                ->with(['vendor:id,name'])
                ->where('payment_status', 'paid')
                ->where('order_status', 'SIAP_DIAMBIL')
                ->latest()
                ->get();
        });
    }

    /**
     * Get processing orders (for canteen display).
     */
    public function getProcessingOrders(): Collection
    {
        return Cache::remember('sse:orders:processing', self::CACHE_TTL, function () {
            return Order::query()
                ->select(['id', 'order_number', 'vendor_id', 'customer_name', 'order_status'])
                ->with(['vendor:id,name'])
                ->where('payment_status', 'paid')
                ->where('order_status', 'DIPROSES')
                ->latest()
                ->get();
        });
    }

    /**
     * Get active orders for a specific customer.
     */
    public function getOrdersForCustomer(int $userId): Collection
    {
        return Cache::remember("sse:orders:customer:{$userId}", self::CACHE_TTL, function () use ($userId) {
            return Order::query()
                ->select(['id', 'order_number', 'vendor_id', 'user_id', 'customer_name', 'order_status', 'total', 'updated_at'])
                ->with([
                    'vendor:id,name',
                    'items:id,order_id,product_name,qty',
                ])
                ->where('user_id', $userId)
                ->where('payment_status', 'paid')
                ->whereIn('order_status', ['PENDING', 'DIPROSES', 'SIAP_DIAMBIL'])
                ->latest()
                ->get();
        });
    }

    /**
     * Get a single order's current status (for single-order tracking SSE).
     * Cached per-order with its own version.
     */
    public function getOrderStatus(int $orderId): ?array
    {
        return Cache::remember("sse:order:{$orderId}:status", self::CACHE_TTL, function () use ($orderId) {
            $order = Order::query()
                ->select(['id', 'order_number', 'order_status', 'updated_at'])
                ->find($orderId);

            if (!$order) {
                return null;
            }

            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'order_status' => $order->order_status,
                'updated_at' => $order->updated_at?->toISOString(),
            ];
        });
    }

    /**
     * Get the global version counter.
     * Integer version is more reliable than timestamp comparison.
     */
    public function getVersion(): int
    {
        return (int) Cache::get('sse:orders:version', 0);
    }

    /**
     * Get the per-order version counter (for single-order tracking).
     */
    public function getOrderVersion(int $orderId): int
    {
        return (int) Cache::get("sse:order:{$orderId}:version", 0);
    }

    /**
     * Invalidate all SSE caches and increment version.
     * Called after status changes to ensure fresh data on next SSE tick.
     */
    public function broadcastOrderUpdate(Order $order): void
    {
        // Invalidate collection caches
        Cache::forget('sse:orders:active');
        Cache::forget('sse:orders:ready');
        Cache::forget('sse:orders:processing');
        Cache::forget("sse:orders:customer:{$order->user_id}");

        // Invalidate single-order cache
        Cache::forget("sse:order:{$order->id}:status");

        // Increment global version (triggers SSE to send new data)
        Cache::increment('sse:orders:version');

        // Increment per-order version
        $orderVersionKey = "sse:order:{$order->id}:version";
        $currentVersion = (int) Cache::get($orderVersionKey, 0);
        Cache::put($orderVersionKey, $currentVersion + 1, self::VERSION_TTL);

        // Store last changed order info for delta events
        Cache::put('sse:orders:last_change', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'order_status' => $order->order_status,
            'vendor_name' => $order->vendor?->name,
            'timestamp' => now()->toISOString(),
        ], self::CACHE_TTL);
    }

    /**
     * Get info about the last changed order (for delta SSE events).
     */
    public function getLastChange(): ?array
    {
        return Cache::get('sse:orders:last_change');
    }

    /**
     * Update order status and broadcast the change.
     */
    public function updateOrderStatus(Order $order, string $newStatus): Order
    {
        $validStatuses = ['PENDING', 'DIPROSES', 'SIAP_DIAMBIL', 'SELESAI'];

        if (! in_array($newStatus, $validStatuses, true)) {
            throw new \InvalidArgumentException("Invalid order status: {$newStatus}");
        }

        $order->update(['order_status' => $newStatus]);
        $order->order_status = $newStatus;

        $this->broadcastOrderUpdate($order);

        return $order;
    }
}
