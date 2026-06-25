<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Modo demo: simula aprobación inmediata sin API externa.
     */
    public function createPreference(Order $order): array
    {
        return [
            'success'       => true,
            'demo'          => true,
            'preference_id' => 'DEMO-' . strtoupper(Str::random(8)),
            'init_point'    => route('payment.demo', $order->id),
        ];
    }

    public function verifyPayment(string $paymentId): array
    {
        return [
            'success'         => true,
            'status'          => 'approved',
            'order_reference' => $paymentId,
        ];
    }

    public function handleWebhook(array $data): void
    {
        // No-op en modo demo
    }
}
