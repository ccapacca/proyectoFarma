<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private User    $user;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user    = User::factory()->create(['status' => 'activo', 'role' => 'cliente']);
        $category      = Category::factory()->create();
        $this->product = Product::factory()->create([
            'category_id'    => $category->id,
            'price'          => 50.00,
            'stock_quantity' => 10,
        ]);
    }

    // ─── Autenticación ────────────────────────────────────────────────────────

    public function test_guest_cannot_view_orders(): void
    {
        $this->get(route('orders.my-orders'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_checkout(): void
    {
        $this->get(route('checkout'))->assertRedirect(route('login'));
    }

    // ─── Checkout ────────────────────────────────────────────────────────────

    public function test_checkout_redirects_to_cart_when_empty(): void
    {
        $response = $this->actingAs($this->user)->get(route('checkout'));
        $response->assertRedirect(route('cart.show'));
    }

    public function test_checkout_shows_page_with_items_in_cart(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 1,
        ]);

        $response = $this->actingAs($this->user)->get(route('checkout'));
        $response->assertStatus(200);
    }

    // ─── Creación de orden ────────────────────────────────────────────────────

    public function test_user_can_place_an_order(): void
    {
        Event::fake();

        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 2,
        ]);

        $response = $this->actingAs($this->user)->post(route('order.store'), [
            'payment_method'   => 'contra_entrega',
            'shipping_address' => 'Av. Test 123, Lima',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'status'  => OrderStatus::Procesando->value,
        ]);

        // Stock debe haberse descontado
        $this->assertEquals(8, $this->product->fresh()->stock_quantity);
    }

    public function test_order_store_requires_shipping_address(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('order.store'), [
            'payment_method' => 'contra_entrega',
            // shipping_address omitida
        ]);

        $response->assertSessionHasErrors('shipping_address');
    }

    public function test_order_store_requires_valid_payment_method(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 1,
        ]);

        $response = $this->actingAs($this->user)->post(route('order.store'), [
            'payment_method'   => 'bitcoin',
            'shipping_address' => 'Av. Test 123',
        ]);

        $response->assertSessionHasErrors('payment_method');
    }

    public function test_order_store_clears_cart_after_success(): void
    {
        Event::fake();

        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 1,
        ]);

        $this->actingAs($this->user)->post(route('order.store'), [
            'payment_method'   => 'contra_entrega',
            'shipping_address' => 'Av. Test 123, Lima',
        ]);

        $cart = $this->user->cart()->with('items')->first();
        $this->assertEquals(0, $cart?->items->count() ?? 0);
    }

    // ─── Visualización ───────────────────────────────────────────────────────

    public function test_user_can_view_own_orders_list(): void
    {
        Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('orders.my-orders'));
        $response->assertStatus(200);
    }

    public function test_user_can_view_own_order_detail(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('orders.show', $order));
        $response->assertStatus(200);
    }

    public function test_user_cannot_view_other_users_order(): void
    {
        $otherUser = User::factory()->create();
        $order     = Order::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->get(route('orders.show', $order));
        $response->assertStatus(403);
    }

    // ─── Boleta ──────────────────────────────────────────────────────────────

    public function test_user_can_view_own_boleta(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('orders.boleta', $order));
        $response->assertStatus(200);
    }

    public function test_user_cannot_view_other_users_boleta(): void
    {
        $otherUser = User::factory()->create();
        $order     = Order::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->get(route('orders.boleta', $order));
        $response->assertStatus(403);
    }

    // ─── Modelo ───────────────────────────────────────────────────────────────

    public function test_order_can_be_cancelled_when_pending(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Pendiente->value]);
        $this->assertTrue($order->canBeCancelled());
    }

    public function test_order_cannot_be_cancelled_when_delivered(): void
    {
        $order = Order::factory()->entregado()->create();
        $this->assertFalse($order->canBeCancelled());
    }

    public function test_order_status_label_returns_spanish_text(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Pendiente->value]);
        $this->assertSame('Pendiente', $order->status_label);
    }
}
