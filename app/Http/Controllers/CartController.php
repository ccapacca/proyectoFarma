<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getOrCreateCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()]);
    }

    public function show()
    {
        $cart = Cart::with('items.product.category')
            ->where('user_id', auth()->id())
            ->first();

        return view('cart.index', compact('cart'));
    }

    public function add(AddToCartRequest $request)
    {
        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active) {
            return back()->with('error', 'Este producto no está disponible.');
        }

        if (!$product->hasEnoughStock($request->quantity)) {
            return back()->with('error', "Solo hay {$product->stock_quantity} unidades disponibles.");
        }

        $cart = $this->getOrCreateCart();

        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $newQty = $existingItem->quantity + $request->quantity;
            if (!$product->hasEnoughStock($newQty)) {
                return back()->with('error', "No hay suficiente stock. Tienes {$existingItem->quantity} en tu carrito.");
            }
            $existingItem->update(['quantity' => $newQty]);
        } else {
            $cart->items()->create([
                'product_id'     => $product->id,
                'quantity'       => $request->quantity,
                'price_at_time'  => $product->price,
            ]);
        }

        return back()->with('success', "'{$product->name}' agregado al carrito.");
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeCartItem($item);

        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        if (!$item->product->hasEnoughStock($request->quantity)) {
            return back()->with('error', "Solo hay {$item->product->stock_quantity} unidades disponibles.");
        }

        $item->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Carrito actualizado.');
    }

    public function destroy(CartItem $item)
    {
        $this->authorizeCartItem($item);
        $name = $item->product->name;
        $item->delete();

        return back()->with('success', "'{$name}' eliminado del carrito.");
    }

    public function clear()
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        $cart?->items()->delete();

        return back()->with('success', 'Carrito vaciado.');
    }

    public function count()
    {
        $cart  = Cart::with('items')->where('user_id', auth()->id())->first();
        $count = $cart ? $cart->item_count : 0;

        return response()->json(['count' => $count]);
    }

    private function authorizeCartItem(CartItem $item): void
    {
        $cart = Cart::where('user_id', auth()->id())->firstOrFail();
        abort_unless($item->cart_id === $cart->id, 403);
    }
}
