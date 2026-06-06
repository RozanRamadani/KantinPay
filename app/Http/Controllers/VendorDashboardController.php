<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vendor;
use Illuminate\View\View;

class VendorDashboardController extends Controller
{
    public function index(): View
    {
        $vendor = Vendor::query()->findOrFail(session('vendor_id'));

        $latestOrders = Order::query()
            ->with(['items'])
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->take(5)
            ->get();

        return view('vendor.dashboard', [
            'vendor' => $vendor,
            'menuCount' => $vendor->menus()->count(),
            'paidOrderCount' => Order::query()->where('vendor_id', $vendor->id)->where('payment_status', 'paid')->count(),
            'pendingOrderCount' => Order::query()->where('vendor_id', $vendor->id)->where('payment_status', 'pending')->count(),
            'latestOrders' => $latestOrders,
        ]);
    }
}
