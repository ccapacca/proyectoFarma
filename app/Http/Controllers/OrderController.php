<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Events\OrderCreated;
use App\Http\Requests\StoreOrderRequest;
use App\Models\AuditLog;
use App\Models\Cart;
use App\Models\Delivery;
use App\Models\Order;
use App\Services\EmailService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function __construct(
        private PaymentService $paymentService,
        private EmailService   $emailService
    ) {}

    public function myOrders()
    {
        $orders = Order::with('items.product', 'delivery')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->hasRole(['admin', 'vendedor']), 403);
        $order->load('items.product', 'delivery.repartidor', 'user');
        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $cart = Cart::with('items.product')->where('user_id', auth()->id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Tu carrito está vacío.');
        }

        foreach ($cart->items as $item) {
            if (!$item->product->hasEnoughStock($item->quantity)) {
                return redirect()->route('cart.show')
                    ->with('error', "'{$item->product->name}' no tiene suficiente stock.");
            }
        }

        $addresses = auth()->user()->addresses;
        return view('orders.checkout', compact('cart', 'addresses'));
    }

    public function store(StoreOrderRequest $request)
    {
        $cart = Cart::with('items.product')->where('user_id', auth()->id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Tu carrito está vacío.');
        }

        try {
            DB::beginTransaction();

            // Deduct stock
            foreach ($cart->items as $item) {
                if (!$item->product->hasEnoughStock($item->quantity)) {
                    throw new \Exception("Stock insuficiente para {$item->product->name}");
                }
                $item->product->decrement('stock_quantity', $item->quantity);
            }

            $order = Order::create([
                'user_id'          => auth()->id(),
                'order_number'     => Order::generateOrderNumber(),
                'status'           => OrderStatus::Pendiente->value,
                'subtotal'         => $cart->subtotal,
                'igv_amount'       => $cart->igv_amount,
                'total'            => $cart->total,
                'payment_method'   => $request->payment_method,
                'shipping_address' => $request->shipping_address,
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id'     => $item->product_id,
                    'quantity'       => $item->quantity,
                    'price_at_time'  => $item->price_at_time,
                ]);
            }

            Delivery::create(['order_id' => $order->id]);

            $cart->items()->delete();

            DB::commit();

            AuditLog::record('order_created', 'orders', $order->id, null, ['order_number' => $order->order_number]);

            event(new OrderCreated($order));

            $this->emailService->sendOrderConfirmation($order);

            if (in_array($request->payment_method, ['tarjeta', 'yape', 'plin'])) {
                return redirect()->route('payment.demo', $order->id);
            }

            // contra_entrega: aprobado directamente
            $order->update(['status' => OrderStatus::Procesando->value]);
            return redirect()->route('orders.show', $order->id)
                ->with('success', "Pedido #{$order->order_number} confirmado. Pagarás al recibir.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());
            return back()->with('error', 'Error al procesar el pedido: ' . $e->getMessage());
        }
    }

    public function createPaymentPreference(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        return redirect()->route('payment.demo', $order->id);
    }

    public function showDemoPayment(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        return view('orders.payment-demo', compact('order'));
    }

    public function processDemoPayment(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        // Simular éxito o fallo según botón presionado
        if ($request->input('action') === 'fail') {
            $order->update(['status' => OrderStatus::Cancelado->value]);
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Pago rechazado (simulación). El pedido fue cancelado.');
        }

        $order->update(['status' => OrderStatus::Procesando->value]);

        return redirect()->route('orders.show', $order->id)
            ->with('success', '¡Pago aprobado! Tu pedido #' . $order->order_number . ' está siendo procesado.');
    }

    public function paymentSuccess(Request $request)
    {
        return redirect()->route('orders.my-orders')
            ->with('success', '¡Pago exitoso! Tu pedido está siendo procesado.');
    }

    public function paymentFailed()
    {
        return redirect()->route('orders.my-orders')
            ->with('error', 'El pago no pudo procesarse. Intenta de nuevo.');
    }

    public function paymentPending()
    {
        return redirect()->route('orders.my-orders')
            ->with('warning', 'Tu pago está pendiente de confirmación.');
    }

    public function handlePaymentWebhook(Request $request)
    {
        return response()->json(['status' => 'ok']);
    }

    public function printBoleta(Order $order)
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->hasRole(['admin', 'vendedor']), 403);
        $order->load('items.product', 'user');
        return view('orders.boleta', compact('order'));
    }
}
