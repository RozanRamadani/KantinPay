<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Vendor;
use App\Services\MidtransPaymentService;
use App\Services\OrderRealtimeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        return DB::transaction(function () use ($data, $request) {
            $vendor = Vendor::query()->whereKey($data['vendor_id'])->where('is_active', true)->firstOrFail();
            $menu = Menu::query()
                ->whereKey($data['menu_id'])
                ->where('vendor_id', $vendor->id)
                ->where('is_active', true)
                ->firstOrFail();

            $guest = null;
            $sessionGuestId = $request->session()->get('customer_user_id');

            if ($sessionGuestId) {
                $guest = User::query()->find($sessionGuestId);
            }

            if (! $guest) {
                $nextGuestNumber = (User::query()->max('id') ?? 0) + 1;
                $guestCode = 'Guest_' . str_pad((string) $nextGuestNumber, 7, '0', STR_PAD_LEFT);

                $guest = User::query()->create([
                    'name' => $guestCode,
                    'email' => strtolower($guestCode) . '@paymentgtw.local',
                    'password' => Str::random(32),
                ]);

                $request->session()->put('customer_user_id', $guest->id);
                $request->session()->put('customer_guest_code', $guest->name);
            }

            $quantity = (int) $data['qty'];
            $subtotal = $menu->price * $quantity;

            $order = Order::query()->create([
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'vendor_id' => $vendor->id,
                'user_id' => $guest->id,
                'customer_name' => $guest->name,
                'customer_email' => $guest->email,
                'payment_status' => 'pending',
                'total' => $subtotal,
            ]);

            OrderItem::query()->create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'product_name' => $menu->name,
                'qty' => $quantity,
                'price' => $menu->price,
                'subtotal' => $subtotal,
                'note' => $data['note'] ?? null,
            ]);

            return redirect()
                ->route('orders.show', $order)
                ->with('status', 'Pesanan berhasil dibuat. Lanjutkan ke pembayaran.');
        });
    }

    public function history(Request $request, MidtransPaymentService $midtransPaymentService): View
    {
        $customerId = $request->session()->get('customer_user_id');
        $orders = collect();

        if ($customerId) {
            $orders = Order::query()
                ->with(['vendor', 'items'])
                ->where('user_id', $customerId)
                ->latest()
                ->get();

            $orders
                ->where('payment_status', 'pending')
                ->take(5)
                ->each(function (Order $order) use ($midtransPaymentService) {
                    $midtransPaymentService->syncOrderStatus($order);
                });

            $orders = Order::query()
                ->with(['vendor', 'items'])
                ->where('user_id', $customerId)
                ->latest()
                ->get();
        }

        return view('orders.history', [
            'customerName' => $request->session()->get('customer_guest_code', 'Guest'),
            'orders' => $orders,
        ]);
    }

    public function show(Order $order, MidtransPaymentService $midtransPaymentService): View
    {
        if ($order->payment_status === 'pending') {
            $midtransPaymentService->syncOrderStatus($order);
            $order->refresh();
        }

        $order->load(['vendor', 'customer', 'items.menu']);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function payment(Order $order): View
    {
        $order->load(['vendor', 'items']);

        return view('orders.payment', [
            'order' => $order,
            'snapToken' => null,
            'midtransEnabled' => app(MidtransPaymentService::class)->isConfigured(),
            'selectedMethod' => null,
        ]);
    }

    public function pay(Request $request, Order $order, MidtransPaymentService $midtransPaymentService): View|RedirectResponse
    {
        $data = $request->validate([
            'method' => ['required', 'in:va,qris'],
        ]);

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order)->with('status', 'Pesanan ini sudah lunas.');
        }

        $order->load(['items']);

        if (! $midtransPaymentService->isConfigured()) {
            $paymentReferencePrefix = $data['method'] === 'va' ? 'VA' : 'QRIS';

            $order->update([
                'payment_method' => $data['method'],
                'payment_status' => 'paid',
                'payment_reference' => $paymentReferencePrefix . '-' . $order->order_number,
                'order_status' => 'PENDING',
                'paid_at' => now(),
            ]);

            // Broadcast realtime update
            app(OrderRealtimeService::class)->broadcastOrderUpdate($order);

            return redirect()->route('orders.show', $order)->with('status', 'Midtrans belum dikonfigurasi, jadi pembayaran disimulasikan sebagai lunas.');
        }

        $snapToken = $midtransPaymentService->createSnapToken($order, $data['method']);

        $order->update([
            'payment_method' => $data['method'],
            'payment_status' => 'pending',
            'payment_reference' => 'MIDTRANS-' . $order->order_number,
        ]);

        return view('orders.payment', [
            'order' => $order->fresh(['vendor', 'items']),
            'snapToken' => $snapToken,
            'midtransEnabled' => true,
            'selectedMethod' => $data['method'],
        ]);
    }

    /**
     * Customer realtime order tracking page.
     */
    public function track(Order $order): View
    {
        $order->load(['vendor', 'items.menu']);

        return view('orders.track', [
            'order' => $order,
        ]);
    }
}
