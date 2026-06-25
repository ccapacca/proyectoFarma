<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\SalesAnalysis;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class JobFailureAlert extends Mailable
{
    public function __construct(
        public readonly User $admin,
        public readonly Order $order,
        public readonly SalesAnalysis $analysis,
        public readonly string $errorMessage,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            to: [$this->admin->email],
            subject: "⚠️ Fallo en análisis IA — Orden #{$this->order->order_number}",
        );
    }

    public function content(): Content
    {
        $truncatedError = mb_substr($this->errorMessage, 0, 400);
        $analysisUrl    = url("/admin/pedidos/{$this->order->id}");

        $html = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px'>
            <div style='background:#ef4444;padding:20px;text-align:center;border-radius:8px 8px 0 0'>
                <h1 style='color:white;margin:0'>⚠️ Farmacia Universal — Alerta de Sistema</h1>
            </div>
            <div style='background:#f9f9f9;padding:30px;border-radius:0 0 8px 8px'>
                <h2>Fallo en análisis IA</h2>
                <p>Hola, <strong>{$this->admin->name}</strong>.</p>
                <p>El Job de análisis IA para la siguiente orden ha fallado después de todos los reintentos:</p>
                <table style='width:100%;border-collapse:collapse;margin:16px 0'>
                    <tr><td style='padding:8px;font-weight:bold;width:40%'>Orden</td><td style='padding:8px'>#{$this->order->order_number}</td></tr>
                    <tr style='background:#f3f4f6'><td style='padding:8px;font-weight:bold'>Order ID</td><td style='padding:8px'>{$this->order->id}</td></tr>
                    <tr><td style='padding:8px;font-weight:bold'>Análisis ID</td><td style='padding:8px'>{$this->analysis->id}</td></tr>
                    <tr style='background:#f3f4f6'><td style='padding:8px;font-weight:bold'>Estado actual</td><td style='padding:8px;color:#ef4444'>{$this->analysis->status}</td></tr>
                </table>
                <div style='background:#fee2e2;border:1px solid #fca5a5;border-radius:6px;padding:12px;margin:16px 0'>
                    <strong>Error:</strong>
                    <pre style='margin:8px 0;white-space:pre-wrap;font-size:13px'>{$truncatedError}</pre>
                </div>
                <p>Acciones recomendadas:</p>
                <ol>
                    <li>Verificar que el pipeline IA esté corriendo: <code>python start_pipeline.py</code></li>
                    <li>Re-intentar el análisis desde el panel admin.</li>
                </ol>
                <div style='text-align:center;margin:24px 0'>
                    <a href='{$analysisUrl}' style='background:#10b981;color:white;padding:12px 24px;text-decoration:none;border-radius:6px;font-weight:bold'>
                        Ver orden en panel admin
                    </a>
                </div>
            </div>
        </div>";

        return new Content(htmlString: $html);
    }
}
