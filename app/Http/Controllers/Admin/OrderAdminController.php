<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Enums\SalesAnalysisStatus;
use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Jobs\AnalyzeSalesWithAgentsJob;
use App\Models\AuditLog;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\SalesAnalysis;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function __construct(private EmailService $emailService) {}

    public function index(Request $request)
    {
        $query = Order::with('user', 'salesAnalysis')->latest();

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($search = $request->search) {
            $query->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'LIKE', "%{$search}%"));
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'delivery.repartidor', 'user', 'salesAnalysis');
        $repartidores = User::where('role', 'repartidor')->where('status', 'activo')->get();

        return view('admin.orders.show', compact('order', 'repartidores'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => ['required', OrderStatus::validationRule()]]);

        $old = $order->status;
        $order->update(['status' => $request->status]);

        AuditLog::record('order_status_changed', 'orders', $order->id,
            ['status' => $old],
            ['status' => $request->status]
        );

        $this->emailService->sendDeliveryNotification($order, $order->status_label);

        return back()->with('success', 'Estado del pedido actualizado.');
    }

    public function statusCheck(Order $order)
    {
        $analysis = $order->salesAnalysis;
        $status   = $analysis?->status ?? 'none';
        return response()->json(['status' => $status]);
    }

    public function bulkAnalyze()
    {
        // Verificar que el pipeline IA esté disponible antes de despachar jobs
        $pipelineUrl = config('services.pipeline.url', 'http://localhost:5000');
        try {
            $ping = \Illuminate\Support\Facades\Http::timeout(5)->get("{$pipelineUrl}/health");
            if (! $ping->successful()) {
                return back()->with('error', "El pipeline IA no está disponible (HTTP {$ping->status()}). Levanta el servidor Python antes de analizar.");
            }
        } catch (\Exception $e) {
            return back()->with('error', "No se puede conectar al pipeline IA en {$pipelineUrl}. Verifica que esté corriendo con: python start_pipeline.py");
        }

        $orders = Order::whereDoesntHave('salesAnalysis')
            ->orWhereHas('salesAnalysis', fn($q) => $q->where('status', 'error'))
            ->with('items.product', 'user')
            ->get();

        $count = 0;
        foreach ($orders as $order) {
            $analysis = $order->salesAnalysis;
            if ($analysis) {
                $analysis->update(['status' => 'pending', 'resultado_json' => null,
                    'extraccion_json' => null, 'analisis_json' => null, 'insights_json' => null, 'error_message' => null]);
            } else {
                SalesAnalysis::create(['order_id' => $order->id, 'status' => 'pending']);
            }
            AnalyzeSalesWithAgentsJob::dispatch($order);
            $count++;
        }

        return back()->with('success', "{$count} pedidos enviados a análisis IA. El proceso corre en segundo plano.");
    }

    public function triggerAnalysis(Order $order)
    {
        $analysis = $order->salesAnalysis;

        if ($analysis && $analysis->status === SalesAnalysisStatus::Pending->value) {
            return back()->with('info', 'El análisis ya está en proceso.');
        }

        // Verificar que el pipeline IA esté disponible
        $pipelineUrl = config('services.pipeline.url', 'http://localhost:5000');
        try {
            $ping = \Illuminate\Support\Facades\Http::timeout(5)->get("{$pipelineUrl}/health");
            if (! $ping->successful()) {
                return back()->with('error', "Pipeline IA no disponible (HTTP {$ping->status()}). Levanta el servidor Python.");
            }
        } catch (\Exception $e) {
            return back()->with('error', "No se puede conectar al pipeline IA en {$pipelineUrl}. Verifica que esté corriendo.");
        }

        if ($analysis) {
            $analysis->update(['status' => 'pending', 'resultado_json' => null,
                'extraccion_json' => null, 'analisis_json' => null, 'insights_json' => null]);
        } else {
            SalesAnalysis::create(['order_id' => $order->id, 'status' => 'pending']);
        }

        AnalyzeSalesWithAgentsJob::dispatch($order);

        return back()->with('success', 'Análisis iniciado. La página se actualizará automáticamente.');
    }

    public function assignDelivery(Request $request, Order $order)
    {
        $request->validate(['repartidor_id' => 'required|exists:users,id']);

        $delivery = $order->delivery ?? Delivery::create(['order_id' => $order->id]);

        $delivery->update([
            'repartidor_id' => $request->repartidor_id,
            'status'        => DeliveryStatus::Asignado->value,
            'assigned_at'   => now(),
        ]);

        $order->update(['status' => OrderStatus::Despachado->value]);

        return back()->with('success', 'Repartidor asignado correctamente.');
    }
}
