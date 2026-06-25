<?php

namespace App\Services;

use App\Mail\JobFailureAlert;
use App\Models\Order;
use App\Models\Prescription;
use App\Models\SalesAnalysis;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendVerificationEmail(User $user, string $token): void
    {
        try {
            $verifyUrl = route('verify-email', ['token' => $token]);

            Mail::send([], [], function ($mail) use ($user, $verifyUrl) {
                $mail->to($user->email, $user->name)
                     ->subject('Verifica tu cuenta en Farmacia Universal')
                     ->html($this->buildVerificationEmailHtml($user->name, $verifyUrl));
            });
        } catch (\Exception $e) {
            Log::error('Email verification error: ' . $e->getMessage());
        }
    }

    public function sendOrderConfirmation(Order $order): void
    {
        try {
            Mail::send([], [], function ($mail) use ($order) {
                $mail->to($order->user->email, $order->user->name)
                     ->subject("Confirmación de pedido #{$order->order_number} - Farmacia Universal")
                     ->html($this->buildOrderConfirmationHtml($order));
            });
        } catch (\Exception $e) {
            Log::error('Order confirmation email error: ' . $e->getMessage());
        }
    }

    public function sendDeliveryNotification(Order $order, string $status): void
    {
        try {
            Mail::send([], [], function ($mail) use ($order, $status) {
                $mail->to($order->user->email, $order->user->name)
                     ->subject("Actualización de tu pedido #{$order->order_number} - Farmacia Universal")
                     ->html($this->buildDeliveryNotificationHtml($order, $status));
            });
        } catch (\Exception $e) {
            Log::error('Delivery notification email error: ' . $e->getMessage());
        }
    }

    public function sendAnalysisSuccessAlert(SalesAnalysis $analysis): void
    {
        try {
            $admins = User::where('role', 'admin')->where('status', 'activo')->get();
            if ($admins->isEmpty()) {
                return;
            }

            $filename = $analysis->original_filename ?? "Análisis #{$analysis->id}";
            $source   = match ($analysis->source) {
                'auto_order'      => "Orden automática #{$analysis->order_id}",
                'manual_laravel'  => "Subida manual",
                'prescription'    => "Receta médica",
                'manual_pipeline' => "Pipeline web",
                default           => $analysis->source ?? 'Desconocido',
            };
            $meds  = $analysis->extraccion_json['medicamentos'] ?? [];
            $total = $analysis->extraccion_json['total'] ?? 0;

            $rows = implode('', array_map(fn($m) =>
                "<tr><td style='padding:4px 8px'>" . htmlspecialchars($m['nombre'] ?? '') . "</td>"
                . "<td style='padding:4px 8px;text-align:center'>" . ($m['cantidad'] ?? 1) . "</td>"
                . "<td style='padding:4px 8px;text-align:right'>S/ " . number_format((float)($m['precio_unitario'] ?? 0), 2) . "</td></tr>",
                $meds
            ));

            $html = "
            <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px'>
                <div style='background:#10b981;padding:20px;text-align:center;border-radius:8px 8px 0 0'>
                    <h1 style='color:white;margin:0'>✅ Análisis IA Completado</h1>
                </div>
                <div style='background:#f9f9f9;padding:30px;border-radius:0 0 8px 8px'>
                    <p><strong>Archivo:</strong> " . htmlspecialchars($filename) . "</p>
                    <p><strong>Fuente:</strong> {$source}</p>
                    <p><strong>Fecha:</strong> " . now()->format('d/m/Y H:i') . "</p>
                    " . ($rows ? "
                    <h3 style='margin-top:16px'>Medicamentos detectados (" . count($meds) . ")</h3>
                    <table style='width:100%;border-collapse:collapse;background:white;border:1px solid #e5e7eb'>
                        <tr style='background:#f3f4f6'><th style='padding:4px 8px;text-align:left'>Medicamento</th><th style='padding:4px 8px'>Cant.</th><th style='padding:4px 8px;text-align:right'>Precio</th></tr>
                        {$rows}
                    </table>
                    <p style='margin-top:8px'><strong>Total:</strong> S/ " . number_format((float)$total, 2) . "</p>" : "<p><em>No se detectaron medicamentos.</em></p>") . "
                </div>
            </div>";

            foreach ($admins as $admin) {
                Mail::send([], [], function ($mail) use ($admin, $filename, $html) {
                    $mail->to($admin->email, $admin->name)
                         ->subject("✅ Análisis IA completado: {$filename}")
                         ->html($html);
                });
            }
        } catch (\Exception $e) {
            Log::error('Failed to send analysis success alert: ' . $e->getMessage());
        }
    }

    public function sendJobFailureAlert(Order $order, SalesAnalysis $analysis, string $errorMessage): void
    {
        try {
            $admins = User::where('role', 'admin')->where('status', 'activo')->get();

            if ($admins->isEmpty()) {
                Log::warning("No active admins found to notify about job failure for order {$order->id}");
                return;
            }

            foreach ($admins as $admin) {
                Mail::send(new JobFailureAlert($admin, $order, $analysis, $errorMessage));
            }
        } catch (\Exception $e) {
            Log::error('Failed to send job failure alert email: ' . $e->getMessage());
        }
    }

    public function sendPrescriptionResult(Prescription $prescription): void
    {
        try {
            $status = $prescription->isValid() ? 'aprobada' : 'rechazada';
            Mail::send([], [], function ($mail) use ($prescription, $status) {
                $mail->to($prescription->user->email, $prescription->user->name)
                     ->subject("Tu receta médica ha sido {$status} - Farmacia Universal")
                     ->html($this->buildPrescriptionResultHtml($prescription));
            });
        } catch (\Exception $e) {
            Log::error('Prescription result email error: ' . $e->getMessage());
        }
    }

    private function buildVerificationEmailHtml(string $name, string $url): string
    {
        return "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px'>
            <div style='background:#10b981;padding:20px;text-align:center;border-radius:8px 8px 0 0'>
                <h1 style='color:white;margin:0'>Farmacia Universal</h1>
            </div>
            <div style='background:#f9f9f9;padding:30px;border-radius:0 0 8px 8px'>
                <h2>Hola, {$name}!</h2>
                <p>Gracias por registrarte en Farmacia Universal. Por favor verifica tu correo electrónico haciendo clic en el botón de abajo:</p>
                <div style='text-align:center;margin:30px 0'>
                    <a href='{$url}' style='background:#10b981;color:white;padding:12px 24px;text-decoration:none;border-radius:6px;font-weight:bold'>
                        Verificar mi cuenta
                    </a>
                </div>
                <p style='color:#666;font-size:14px'>Este enlace expirará en 24 horas. Si no creaste esta cuenta, ignora este correo.</p>
            </div>
        </div>";
    }

    private function buildOrderConfirmationHtml(Order $order): string
    {
        $items = $order->items->map(fn($i) =>
            "<tr><td>{$i->product->name}</td><td>{$i->quantity}</td><td>S/ " . number_format($i->price_at_time, 2) . "</td></tr>"
        )->implode('');

        return "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px'>
            <div style='background:#10b981;padding:20px;text-align:center'>
                <h1 style='color:white'>Farmacia Universal - Pedido Confirmado</h1>
            </div>
            <div style='padding:20px'>
                <h2>Pedido #{$order->order_number}</h2>
                <p>Hola {$order->user->name}, tu pedido ha sido recibido y está siendo procesado.</p>
                <table style='width:100%;border-collapse:collapse'>
                    <tr style='background:#f3f4f6'><th>Producto</th><th>Cant.</th><th>Precio</th></tr>
                    {$items}
                </table>
                <p><strong>Total: S/ " . number_format($order->total, 2) . "</strong></p>
                <p>Recibirás actualizaciones sobre el estado de tu entrega.</p>
            </div>
        </div>";
    }

    private function buildDeliveryNotificationHtml(Order $order, string $status): string
    {
        return "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px'>
            <div style='background:#10b981;padding:20px;text-align:center'>
                <h1 style='color:white'>Farmacia Universal - Actualización de Pedido</h1>
            </div>
            <div style='padding:20px'>
                <h2>Pedido #{$order->order_number}</h2>
                <p>El estado de tu pedido ha cambiado a: <strong>{$status}</strong></p>
            </div>
        </div>";
    }

    private function buildPrescriptionResultHtml(Prescription $prescription): string
    {
        $statusText = $prescription->isValid() ? 'APROBADA ✅' : 'RECHAZADA ❌';
        $notes = $prescription->validation_notes ? "<p><strong>Notas:</strong> {$prescription->validation_notes}</p>" : '';

        return "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px'>
            <div style='background:#10b981;padding:20px;text-align:center'>
                <h1 style='color:white'>Farmacia Universal - Resultado de Receta</h1>
            </div>
            <div style='padding:20px'>
                <p>Tu receta médica ha sido <strong>{$statusText}</strong></p>
                {$notes}
            </div>
        </div>";
    }
}
