<?php

namespace App\Jobs;

use App\Enums\SalesAnalysisStatus;
use App\Models\Order;
use App\Models\SalesAnalysis;
use App\Services\EmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalyzeSalesWithAgentsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 300; // segundos — mismo TTL que el timeout del job

    public int $timeout = 300;
    public int $tries   = 3;

    public function backoff(): array
    {
        return [30, 120]; // retry after 30s, then 120s
    }

    public function __construct(public Order $order) {}

    public function uniqueId(): string
    {
        return (string) $this->order->id;
    }

    public function handle(): void
    {
        $analysis = SalesAnalysis::firstOrCreate(
            ['order_id' => $this->order->id],
            ['status' => SalesAnalysisStatus::Pending->value, 'source' => 'auto_order']
        );

        try {
            $order       = $this->order->load('items.product', 'user');
            $orderJson   = $this->buildOrderJson($order);
            $pipelineUrl = config('services.pipeline.url', 'http://localhost:5000');

            $pipelineKey = config('services.pipeline.key');
            $request     = Http::timeout(270)->asForm();
            if ($pipelineKey) {
                $request = $request->withHeaders(['X-Pipeline-Key' => $pipelineKey]);
            }

            $response = $request->post("{$pipelineUrl}/agentes/analizar-json", [
                'order_id'   => $order->id,
                'order_json' => json_encode($orderJson),
            ]);

            if ($response->successful()) {
                $data    = $response->json();
                $agentes = $data['agentes'] ?? $data;

                // FIX 5: override extraccion with real order data so product names
                // are always correct regardless of what the LLM extracted.
                $extraccionReal = [
                    'medicamentos'    => $orderJson['medicamentos'],
                    'cliente'         => $orderJson['cliente'],
                    'fecha'           => $order->created_at->format('d/m/Y'),
                    'numero_boleta'   => $orderJson['order_number'],
                    'subtotal_sin_igv'=> $orderJson['subtotal'],
                    'igv'             => $orderJson['igv'],
                    'total'           => $orderJson['total'],
                ];

                // Keep LLM extraccion as fallback only if it returned medicamentos
                $llmExtraccion = $agentes['extraccion'] ?? [];
                if (!empty($llmExtraccion['medicamentos'])) {
                    // Use real names but LLM may add extra normalization context
                    $extraccionReal['llm_notas'] = $llmExtraccion['raw'] ?? null;
                }

                $analysis->update([
                    'extraccion_json' => $extraccionReal,
                    'analisis_json'   => $agentes['analisis'] ?? null,
                    'insights_json'   => $agentes['insights'] ?? null,
                    'resultado_json'  => null,
                    'status'          => SalesAnalysisStatus::Extracted->value,
                    'error_message'   => null,
                    'extracted_at'    => now(),
                ]);

                try {
                    app(\App\Services\EmailService::class)->sendAnalysisSuccessAlert($analysis->fresh());
                } catch (\Throwable) {}
            } else {
                $msg = "HTTP {$response->status()}: " . substr($response->body(), 0, 500);
                Log::warning("Pipeline error for order {$order->id}: {$msg}");
                $analysis->update(['status' => SalesAnalysisStatus::Error->value, 'error_message' => $msg]);
            }
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            Log::error("AnalyzeSalesWithAgentsJob failed order {$this->order->id}: {$msg}");
            $analysis->update(['status' => 'error', 'error_message' => substr($msg, 0, 500)]);
        }
    }

    /**
     * Ejecutado por Laravel cuando todos los reintentos se agotan.
     * Garantiza estado 'error' en BD y notifica a todos los admins activos.
     */
    public function failed(\Throwable $exception): void
    {
        $errorMsg = substr($exception->getMessage(), 0, 500);

        Log::error("AnalyzeSalesWithAgentsJob permanently failed for order {$this->order->id}: {$errorMsg}");

        $analysis = SalesAnalysis::where('order_id', $this->order->id)->first();

        if ($analysis) {
            $analysis->update([
                'status'        => SalesAnalysisStatus::Error->value,
                'error_message' => "[AGOTADOS REINTENTOS] {$errorMsg}",
            ]);
        } else {
            $analysis = SalesAnalysis::create([
                'order_id'      => $this->order->id,
                'status'        => SalesAnalysisStatus::Error->value,
                'error_message' => "[AGOTADOS REINTENTOS] {$errorMsg}",
            ]);
        }

        try {
            app(EmailService::class)->sendJobFailureAlert($this->order, $analysis, $errorMsg);
        } catch (\Throwable $e) {
            Log::error("Could not send job failure alert email: " . $e->getMessage());
        }
    }

    private function buildOrderJson(Order $order): array
    {
        return [
            'order_id'     => $order->id,
            'order_number' => $order->order_number,
            'cliente'      => $order->user->name,
            'email'        => $order->user->email,
            'total'        => (float) $order->total,
            'subtotal'     => (float) $order->subtotal,
            'igv'          => (float) $order->igv_amount,
            'medicamentos' => $order->items->map(fn ($item) => [
                'nombre'          => $item->product->name,
                'cantidad'        => $item->quantity,
                'precio_unitario' => (float) $item->price_at_time,
                'subtotal'        => round($item->quantity * $item->price_at_time, 2),
            ])->toArray(),
        ];
    }
}
