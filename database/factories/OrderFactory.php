<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 20, 300);
        $igv      = round($subtotal * 0.18, 2);

        return [
            'user_id'        => User::factory(),
            'order_number'   => Order::generateOrderNumber(),
            'status'         => OrderStatus::Pendiente->value,
            'subtotal'       => $subtotal,
            'igv_amount'     => $igv,
            'total'          => $subtotal + $igv,
            'payment_method' => 'contra_entrega',
            'shipping_address' => fake()->address(),
        ];
    }

    public function procesando(): static
    {
        return $this->state(['status' => OrderStatus::Procesando->value]);
    }

    public function entregado(): static
    {
        return $this->state(['status' => OrderStatus::Entregado->value]);
    }

    public function cancelado(): static
    {
        return $this->state(['status' => OrderStatus::Cancelado->value]);
    }
}
