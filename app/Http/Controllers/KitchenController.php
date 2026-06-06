<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderRealtimeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function __construct(
        private readonly OrderRealtimeService $realtimeService,
    ) {}

    /**
     * Kitchen dashboard — shows all active orders.
     * GET /dapur
     */
    public function index(): View
    {
        $orders = $this->realtimeService->getRealtimeOrders();

        return view('kitchen.index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Canteen display — shows ready-to-pickup orders.
     * GET /display
     */
    public function display(): View
    {
        $readyOrders = $this->realtimeService->getReadyOrders();
        $processingOrders = $this->realtimeService->getProcessingOrders();

        return view('kitchen.display', [
            'readyOrders' => $readyOrders,
            'processingOrders' => $processingOrders,
        ]);
    }

    /**
     * Update order status from kitchen.
     * POST /dapur/orders/{order}/status
     */
    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:PENDING,DIPROSES,SIAP_DIAMBIL,SELESAI'],
        ]);

        $oldStatus = $order->order_status;
        $this->realtimeService->updateOrderStatus($order, $data['status']);

        return response()->json([
            'success' => true,
            'message' => "Status pesanan {$order->order_number} berubah dari {$oldStatus} menjadi {$data['status']}",
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'order_status' => $data['status'],
            ],
        ]);
    }
}
