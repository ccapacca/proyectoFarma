<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['status' => 'activo', 'phone' => '987654321', 'role' => 'cliente']);
        $category   = Category::create(['name' => 'Test Category', 'slug' => 'test']);
        $this->product = Product::create([
            'name'       => 'Paracetamol 500mg',
            'sku'        => 'TEST-001',
            'category_id' => $category->id,
            'price'      => 10.00,
            'stock_quantity' => 5,
            'is_active'  => true,
            'requires_prescription' => false,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('cart.show'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_empty_cart(): void
    {
        $response = $this->actingAs($this->user)->get(route('cart.show'));
        $response->assertStatus(200);
    }

    public function test_user_can_add_product_to_cart(): void
    {
        $response = $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 2,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity'   => 2,
        ]);
    }

    public function test_cannot_add_more_than_available_stock(): void
    {
        $response = $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 10, // stock is 5, so 10 exceeds it and triggers the error
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_user_can_update_cart_quantity(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 1,
        ]);

        $cart = $this->user->cart()->first();
        $item = $cart->items()->first();

        $response = $this->actingAs($this->user)->patch(route('cart.update', $item), [
            'quantity' => 3,
        ]);

        $response->assertRedirect();
        $this->assertEquals(3, $item->fresh()->quantity);
    }

    public function test_user_can_remove_item_from_cart(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 1,
        ]);

        $cart = $this->user->cart()->first();
        $item = $cart->items()->first();

        $response = $this->actingAs($this->user)->delete(route('cart.remove', $item));

        $response->assertRedirect();
        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_user_can_clear_cart(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 2,
        ]);

        $response = $this->actingAs($this->user)->post(route('cart.clear'));
        $response->assertRedirect();

        $cart = $this->user->cart()->first();
        $this->assertEquals(0, $cart?->items->count() ?? 0);
    }

    public function test_cart_calculates_igv_correctly(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity'   => 1,
        ]);

        $cart = $this->user->cart()->with('items.product')->first();
        $this->assertEquals(10.00, $cart->subtotal);
        $this->assertEquals(1.80, $cart->igv_amount);
        $this->assertEquals(11.80, $cart->total);
    }
}
