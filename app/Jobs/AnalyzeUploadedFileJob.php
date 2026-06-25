<?php

namespace App\Jobs;

use App\Enums\SalesAnalysisStatus;
use App\Models\SalesAnalysis;
use App\Services\EmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AnalyzeUploadedFileJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries   = 3;

    public function backoff(): array
    {
        return [30, 120];
    }

    public function __construct(public SalesAnalysis $analysis) {}

    public function handle(): void
    {
        $pipelineUrl = config('services.pipeline.url', 'http://localhost:5000');
        $pipelineKey = config('services.pipeline.key');

        // Health check — on failure, release back to queue without deleting the file
        try {
            $ping = Http::timeout(5)->get("{$pipelineUrl}/health");
            if (! $ping->successful()) {
                throw new \RuntimeException("Pipeline no disponible (HTTP {$ping->status()})");
            }
        } catch (\Exception $e) {
            // Release for retry; file must NOT be deleted so the next attempt can use it
            $this->release(30);
            return;
        }

        $storagePath = $this->analysis->file_path;
        if (! $storagePath || ! Storage::exists($storagePath)) {
            $this->analysis->update([
                'status'        => SalesAnalysisStatus::Error->value,
                'error_message' => "Archivo PDF no encontrado en storage.",
            ]);
            return;
        }

        try {
            $pdfContents = Storage::get($storagePath);
            $filename    = $this->analysis->original_filename ?? 'boleta.pdf';

            $request = Http::timeout(270)
                ->attach('file', $pdfContents, $filename);

            if ($this->analysis->order_id) {
                $request = $request->attach('order_id', (string) $this->analysis->order_id);
            }

            if ($pipelineKey) {
                $request = $request->withHeaders(['X-Pipeline-Key' => $pipelineKey]);
            }

            $response = $request->post("{$pipelineUrl}/agentes/analizar");

            if ($response->successful()) {
                $data      = $response->json();
                $resultado = $data['agentes'] ?? $data;

                $this->analysis->update([
                    'extraccion_json' => $resultado['extraccion'] ?? null,
                    'analisis_json'   => $resultado['analisis']   ?? null,
                    'insights_json'   => $resultado['insights']   ?? null,
                    'resultado_json'  => $resultado,
                    'status'          => SalesAnalysisStatus::Extracted->value,
                    'error_message'   => null,
                    'extracted_at'    => now(),
                ]);

                try {
                    app(EmailService::class)->sendAnalysisSuccessAlert($this->analysis->fresh());
                } catch (\Throwable) {}
            } else {
                $msg = "HTTP {$response->status()}: " . substr($response->body(), 0, 300);
                Log::warning("AnalyzeUploadedFileJob pipeline error (analysis #{$this->analysis->id}): {$msg}");
                $this->analysis->update([
                    'status'        => SalesAnalysisStatus::Error->value,
                    'error_message' => $msg,
                ]);
            }
        } catch (\Exception $e) {
            Log::error("AnalyzeUploadedFileJob failed (analysis #{$this->analysis->id}): " . $e->getMessage());
            $this->analysis->update([
                'status'        => SalesAnalysisStatus::Error->value,
                'error_message' => substr($e->getMessage(), 0, 500),
            ]);
        }

        // Clean up stored PDF only after a definitive outcome (success or error)
        if ($storagePath && Storage::exists($storagePath)) {
            Storage::delete($storagePath);
            $this->analysis->update(['file_path' => null]);
        }
    }

    public function failed(\Throwable $exception): void
    {
        $errorMsg = substr($exception->getMessage(), 0, 500);
        Log::error("AnalyzeUploadedFileJob permanently failed (analysis #{$this->analysis->id}): {$errorMsg}");

        $this->analysis->update([
            'status'        => SalesAnalysisStatus::Error->value,
            'error_message' => "[AGOTADOS REINTENTOS] {$errorMsg}",
        ]);

        // Clean up file
        if ($this->analysis->file_path && Storage::exists($this->analysis->file_path)) {
            Storage::delete($this->analysis->file_path);
        }

        try {
            if ($this->analysis->order_id && $this->analysis->order) {
                app(EmailService::class)->sendJobFailureAlert($this->analysis->order, $this->analysis, $errorMsg);
            } else {
                // Manual upload without order — notify admins directly
                $admins = \App\Models\User::where('role', 'admin')->where('status', 'activo')->get();
                $filename = $this->analysis->original_filename ?? "Análisis #{$this->analysis->id}";
                foreach ($admins as $admin) {
                    \Illuminate\Support\Facades\Mail::send([], [], function ($mail) use ($admin, $filename, $errorMsg) {
                        $mail->to($admin->email, $admin->name)
                             ->subject("❌ Análisis IA fallido: {$filename}")
                             ->html("<p>El análisis del archivo <strong>" . htmlspecialchars($filename) . "</strong> falló definitivamente tras todos los reintentos.</p><pre style='background:#fee2e2;padding:12px;border-radius:6px;font-size:12px'>" . htmlspecialchars($errorMsg) . "</pre>");
                    });
                }
            }
        } catch (\Throwable $e) {
            Log::error("Could not send failure alert email: " . $e->getMessage());
        }
    }
}
