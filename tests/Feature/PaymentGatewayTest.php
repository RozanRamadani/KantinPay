<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_order_and_pay_with_va(): void
    {
        config()->set('services.midtrans.server_key', null);

        $this->seed();

        $vendor = Vendor::query()->firstOrFail();
        $menu = Menu::query()->where('vendor_id', $vendor->id)->firstOrFail();

        $response = $this->post(route('orders.store'), [
            'vendor_id' => $vendor->id,
            'menu_id' => $menu->id,
            'qty' => 2,
            'note' => 'tanpa pedas',
        ]);

        $response->assertRedirect();

        $order = Order::query()->latest()->firstOrFail();

        $this->assertSame('pending', $order->payment_status);
        $this->assertSame($menu->price * 2, $order->total);
        $this->assertDatabaseHas('users', [
            'name' => 'Guest_0000001',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => $menu->name,
            'qty' => 2,
        ]);

        $payResponse = $this->post(route('orders.pay', $order), [
            'method' => 'va',
        ]);

        $payResponse->assertRedirect(route('orders.show', $order));

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('va', $order->payment_method);
        $this->assertNotNull($order->paid_at);
    }

    public function test_vendor_can_login_and_see_dashboard(): void
    {
        $this->seed();

        $response = $this->followingRedirects()->post(route('vendor.login.store'), [
            'email' => 'vendor@kantin.test',
            'password' => 'vendor123',
        ]);

        $response->assertSee('Kantin Nusantara');
        $response->assertSee('Dashboard Tenant');
    }
}
