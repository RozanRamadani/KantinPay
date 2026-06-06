<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vendor;
use App\Services\OrderRealtimeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorOrderController extends Controller
{
    public function __construct(
        private readonly OrderRealtimeService $realtimeService,
    ) {}

    public function index(): View
    {
        $vendor = Vendor::query()->findOrFail(session('vendor_id'));

        $orders = Order::query()
            ->with(['customer', 'items'])
            ->where('vendor_id', $vendor->id)
            ->where('payment_status', 'paid')
            ->latest()
            ->get();

        return view('vendor.orders.index', [
            'vendor' => $vendor,
            'orders' => $orders,
        ]);
    }

    public function history(Request $request): View
    {
        $vendor = Vendor::query()->findOrFail(session('vendor_id'));

        $status = $request->query('status');

        $orders = Order::query()
            ->with(['customer', 'items'])
            ->where('vendor_id', $vendor->id)
            ->when(in_array($status, ['pending', 'paid', 'failed'], true), function ($query) use ($status) {
                $query->where('payment_status', $status);
            })
            ->latest()
            ->get();

        return view('vendor.orders.history', [
            'vendor' => $vendor,
            'orders' => $orders,
            'status' => $status,
        ]);
    }

    public function scanner(): View
    {
        $vendor = Vendor::query()->findOrFail(session('vendor_id'));
        return view('vendor.orders.scanner', [
            'vendor' => $vendor,
        ]);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
        ]);

        $vendor = Vendor::query()->findOrFail(session('vendor_id'));
        $order = Order::with('items')->where('vendor_id', $vendor->id)->find($request->order_id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan untuk vendor ini.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'order' => [
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'payment_status' => $order->payment_status,
                'order_status' => $order->order_status,
                'total' => $order->total,
                'items' => $order->items->map(function ($item) {
                    return [
                        'product_name' => $item->product_name,
                        'qty' => $item->qty,
                        'price' => $item->price,
                    ];
                })
            ]
        ]);
    }

    /**
     * Kasir: Verify payment and set order to PENDING for kitchen.
     * POST /vendor/orders/{order}/verify
     */
    public function verifyPayment(Order $order): JsonResponse
    {
        if ($order->payment_status !== 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan belum dibayar.',
            ], 422);
        }

        $this->realtimeService->updateOrderStatus($order, 'PENDING');

        return response()->json([
            'success' => true,
            'message' => "Pembayaran pesanan {$order->order_number} terverifikasi.",
        ]);
    }

    /**
     * Kasir: Send verified order to kitchen.
     * POST /vendor/orders/{order}/send-kitchen
     */
    public function sendToKitchen(Order $order): JsonResponse
    {
        if ($order->payment_status !== 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan belum dibayar.',
            ], 422);
        }

        $this->realtimeService->updateOrderStatus($order, 'DIPROSES');

        return response()->json([
            'success' => true,
            'message' => "Pesanan {$order->order_number} dikirim ke dapur.",
        ]);
    }
}
