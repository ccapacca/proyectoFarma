<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SalesAnalysisStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadAnalysisRequest;
use App\Jobs\AnalyzeUploadedFileJob;
use App\Models\SalesAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnalysisManualController extends Controller
{
    public function index(Request $request)
    {
        $source = $request->get('source', 'all');

        $query = SalesAnalysis::latest();

        if ($source !== 'all') {
            $query->where('source', $source);
        }

        $analyses = $query->paginate(20)->withQueryString();

        $stats = $this->computeStats();

        return view('admin.analisis-manual.index', compact('analyses', 'stats', 'source'));
    }

    public function upload(UploadAnalysisRequest $request)
    {
        $file     = $request->file('pdf');
        $filename = $file->getClientOriginalName();
        $path     = 'analyses/' . Str::uuid() . '.pdf';

        Storage::put($path, $file->get());

        $analysis = SalesAnalysis::create([
            'order_id'          => $request->order_id,
            'source'            => 'manual_laravel',
            'original_filename' => $filename,
            'file_path'         => $path,
            'status'            => SalesAnalysisStatus::Pending->value,
        ]);

        AnalyzeUploadedFileJob::dispatch($analysis);

        Cache::forget('analysis_stats');

        return back()->with('success', "Análisis iniciado para «{$filename}». Los resultados aparecerán en la tabla cuando estén listos.");
    }

    public function show(SalesAnalysis $analysis)
    {
        return response()->json([
            'id'                => $analysis->id,
            'status'            => $analysis->status,
            'source'            => $analysis->source,
            'original_filename' => $analysis->original_filename,
            'extracted_at'      => $analysis->extracted_at?->toISOString(),
            'error_message'     => $analysis->error_message,
            'extraccion'        => $analysis->extraccion_json,
            'analisis'          => $analysis->analisis_json,
            'insights'          => $analysis->insights_json,
        ]);
    }

    public function download(SalesAnalysis $analysis)
    {
        $filename = pathinfo($analysis->original_filename ?? 'analisis', PATHINFO_FILENAME);

        $payload = [
            'id'               => $analysis->id,
            'source'           => $analysis->source,
            'archivo_original' => $analysis->original_filename,
            'fecha_analisis'   => $analysis->extracted_at?->toISOString(),
            'extraccion'       => $analysis->extraccion_json,
            'analisis'         => $analysis->analisis_json,
            'insights'         => $analysis->insights_json,
        ];

        return response()->json($payload, 200, [
            'Content-Disposition' => "attachment; filename=\"analisis_{$filename}.json\"",
            'Content-Type'        => 'application/json',
        ]);
    }

    private function computeStats(): array
    {
        return Cache::remember('analysis_stats', 60, fn () => $this->computeStatsRaw());
    }

    private function computeStatsRaw(): array
    {
        $counts = SalesAnalysis::selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        $total     = $counts->sum();
        $extracted = $counts->get('extracted', 0);
        $pending   = $counts->get('pending', 0);
        $error     = $counts->get('error', 0);

        // Top medicamentos de registros extraídos (últimos 200 para no sobrecargar)
        $topMeds = $this->computeTopMedications();

        // Tendencia últimos 7 días
        $weeklyTrend = SalesAnalysis::where('status', SalesAnalysisStatus::Extracted->value)
            ->where('extracted_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw("DATE(extracted_at) as day, COUNT(*) as total")
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day')
            ->toArray();

        // Fill missing days with 0
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $day         = now()->subDays($i)->format('Y-m-d');
            $trend[$day] = $weeklyTrend[$day] ?? 0;
        }

        // Conteo por fuente
        $bySources = SalesAnalysis::selectRaw("source, count(*) as total")
            ->groupBy('source')
            ->pluck('total', 'source');

        return compact('total', 'extracted', 'pending', 'error', 'topMeds', 'trend', 'bySources');
    }

    private function computeTopMedications(): array
    {
        $counts = [];

        SalesAnalysis::where('status', SalesAnalysisStatus::Extracted->value)
            ->whereNotNull('extraccion_json')
            ->latest()
            ->limit(200)
            ->get(['extraccion_json'])
            ->each(function ($record) use (&$counts) {
                $meds = $record->extraccion_json['medicamentos'] ?? [];
                foreach ($meds as $med) {
                    $name = trim($med['nombre'] ?? $med['name'] ?? '');
                    if ($name) {
                        $counts[$name] = ($counts[$name] ?? 0) + (int) ($med['cantidad'] ?? 1);
                    }
                }
            });

        arsort($counts);

        return array_slice(
            array_map(fn($name, $qty) => ['nombre' => $name, 'cantidad' => $qty], array_keys($counts), $counts),
            0, 8
        );
    }
}
