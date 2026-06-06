<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderRealtimeService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SseController extends Controller
{
    public function __construct(
        private readonly OrderRealtimeService $realtimeService,
    ) {}

    /**
     * SSE stream for all active orders (Kitchen & Display).
     * GET /sse/orders
     *
     * Flow:
     * - First tick: send full data
     * - Subsequent ticks: send only delta (changed order) if version changed
     * - If no change: send heartbeat ping
     */
    public function stream(): StreamedResponse
    {
        return response()->stream(function () {
            $lastVersion = -1;
            $isFirstTick = true;

            while (true) {
                if (connection_aborted()) {
                    break;
                }

                $currentVersion = $this->realtimeService->getVersion();

                if ($isFirstTick) {
                    // First tick: always send full data for initial render
                    $this->sendFullOrderData();
                    $lastVersion = $currentVersion;
                    $isFirstTick = false;
                } elseif ($currentVersion !== $lastVersion) {
                    // Data changed: send delta event (small payload)
                    $lastChange = $this->realtimeService->getLastChange();

                    if ($lastChange) {
                        // Send small delta event
                        $this->sendEvent('order-changed', $lastChange);
                    }

                    // Also send updated stats (very small payload)
                    $orders = $this->realtimeService->getRealtimeOrders();
                    $this->sendEvent('stats-update', [
                        'pending' => $orders->where('order_status', 'PENDING')->count(),
                        'diproses' => $orders->where('order_status', 'DIPROSES')->count(),
                        'siap' => $orders->where('order_status', 'SIAP_DIAMBIL')->count(),
                        'total' => $orders->count(),
                    ]);

                    // Send full data for sync (kitchen needs it for card management)
                    $this->sendFullOrderData();

                    $lastVersion = $currentVersion;
                } else {
                    // No change: send heartbeat to keep connection alive
                    echo ": ping\n\n";
                }

                ob_flush();
                flush();

                sleep(3);
            }
        }, 200, $this->sseHeaders());
    }

    /**
     * SSE stream for a single order (Customer tracking page).
     * GET /sse/orders/{order}
     *
     * Extremely lightweight — only sends status of ONE order.
     */
    public function orderStream(Order $order): StreamedResponse
    {
        $orderId = $order->id;

        return response()->stream(function () use ($orderId) {
            $lastVersion = -1;

            while (true) {
                if (connection_aborted()) {
                    break;
                }

                $currentVersion = $this->realtimeService->getOrderVersion($orderId);

                if ($lastVersion === -1 || $currentVersion !== $lastVersion) {
                    $orderStatus = $this->realtimeService->getOrderStatus($orderId);

                    if ($orderStatus) {
                        $this->sendEvent('order-status', $orderStatus);

                        // If order is SELESAI, tell client to close connection
                        if ($orderStatus['order_status'] === 'SELESAI') {
                            $this->sendEvent('order-completed', [
                                'message' => 'Pesanan selesai',
                            ]);
                            break;
                        }
                    }

                    $lastVersion = $currentVersion;
                } else {
                    // No change: heartbeat
                    echo ": ping\n\n";
                }

                ob_flush();
                flush();

                sleep(3);
            }
        }, 200, $this->sseHeaders());
    }

    /**
     * SSE stream for a specific customer's orders.
     * GET /sse/orders/customer
     * (Kept for backward compatibility, e.g. history page)
     */
    public function customerStream(Request $request): StreamedResponse
    {
        $customerId = $request->session()->get('customer_user_id');

        return response()->stream(function () use ($customerId) {
            $lastVersion = -1;

            while (true) {
                if (connection_aborted()) {
                    break;
                }

                if (! $customerId) {
                    $this->sendEvent('order-update', [
                        'orders' => [],
                        'timestamp' => now()->toISOString(),
                    ]);

                    ob_flush();
                    flush();
                    sleep(10);
                    continue;
                }

                $currentVersion = $this->realtimeService->getVersion();

                if ($lastVersion === -1 || $currentVersion !== $lastVersion) {
                    $orders = $this->realtimeService->getOrdersForCustomer($customerId);

                    $data = [
                        'orders' => $orders->map(fn ($order) => [
                            'id' => $order->id,
                            'order_number' => $order->order_number,
                            'customer_name' => $order->customer_name,
                            'order_status' => $order->order_status,
                            'total' => $order->total,
                            'vendor_name' => $order->vendor?->name,
                            'items' => $order->items->map(fn ($item) => [
                                'product_name' => $item->product_name,
                                'qty' => $item->qty,
                            ]),
                            'updated_at' => $order->updated_at?->toISOString(),
                        ]),
                        'timestamp' => now()->toISOString(),
                    ];

                    $this->sendEvent('order-update', $data);
                    $lastVersion = $currentVersion;
                } else {
                    echo ": ping\n\n";
                }

                ob_flush();
                flush();

                sleep(3);
            }
        }, 200, $this->sseHeaders());
    }

    /**
     * Send full order data event (for kitchen initial load & sync).
     */
    private function sendFullOrderData(): void
    {
        $orders = $this->realtimeService->getRealtimeOrders();
        $readyOrders = $this->realtimeService->getReadyOrders();

        $data = [
            'orders' => $orders->map(fn ($order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'order_status' => $order->order_status,
                'total' => $order->total,
                'vendor_name' => $order->vendor?->name,
                'items' => $order->items->map(fn ($item) => [
                    'product_name' => $item->product_name,
                    'qty' => $item->qty,
                    'price' => $item->price,
                ]),
                'created_at' => $order->created_at?->toISOString(),
                'updated_at' => $order->updated_at?->toISOString(),
            ]),
            'ready_orders' => $readyOrders->map(fn ($order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'vendor_name' => $order->vendor?->name,
            ]),
            'timestamp' => now()->toISOString(),
        ];

        $this->sendEvent('order-update', $data);
    }

    /**
     * Send an SSE event.
     */
    private function sendEvent(string $event, array $data): void
    {
        echo "event: {$event}\n";
        echo 'data: ' . json_encode($data) . "\n\n";
    }

    /**
     * Standard SSE response headers.
     */
    private function sseHeaders(): array
    {
        return [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
            'Connection' => 'keep-alive',
        ];
    }
}
