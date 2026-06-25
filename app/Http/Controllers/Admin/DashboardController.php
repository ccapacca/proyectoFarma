<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Prescription;
use App\Models\Product;
use App\Models\SalesAnalysis;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'today_sales'           => Order::whereDate('created_at', $today)->whereNotIn('status', ['cancelado'])->sum('total'),
            'month_sales'           => Order::where('status', '!=', 'cancelado')->whereMonth('created_at', now()->month)->sum('total'),
            'total_orders'          => Order::count(),
            'pending_orders'        => Order::where('status', 'pendiente')->count(),
            'total_users'           => User::where('role', 'cliente')->count(),
            'active_users'          => User::where('status', 'activo')->count(),
            'total_products'        => Product::active()->count(),
            'low_stock'             => Product::where('stock_quantity', '<', 10)->where('stock_quantity', '>', 0)->count(),
            'out_of_stock'          => Product::where('stock_quantity', 0)->count(),
            'pending_prescriptions' => Prescription::where('status', 'pendiente')->count(),
            'pending_deliveries'    => Delivery::where('status', 'pendiente')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->limit(10)->get();

        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as units_sold'), DB::raw('SUM(order_items.quantity * order_items.price_at_time) as revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        $salesByDay = Order::where('status', '!=', 'cancelado')
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // FIX 6: AI insights metrics from sales_analysis
        $aiStats = $this->buildAiStats();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts', 'salesByDay', 'aiStats'));
    }

    private function buildAiStats(): array
    {
        $total    = SalesAnalysis::count();
        $done     = SalesAnalysis::where('status', 'extracted')->count();
        $pending  = SalesAnalysis::where('status', 'pending')->count();

        // Aggregate top medications from extraccion_json (last 30 days)
        $rows = SalesAnalysis::where('status', 'extracted')
            ->where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('extraccion_json')
            ->pluck('extraccion_json');

        $medAgg = [];
        foreach ($rows as $ext) {
            $meds = is_array($ext) ? ($ext['medicamentos'] ?? []) : [];
            foreach ($meds as $med) {
                $nombre = $med['nombre'] ?? null;
                if (!$nombre) continue;
                $medAgg[$nombre]['cantidad']  = ($medAgg[$nombre]['cantidad']  ?? 0) + ($med['cantidad'] ?? 0);
                $medAgg[$nombre]['ingresos']  = ($medAgg[$nombre]['ingresos']  ?? 0) + ($med['subtotal'] ?? 0);
            }
        }
        arsort($medAgg);
        $topMeds = array_slice(array_map(fn($k, $v) => ['nombre' => $k] + $v, array_keys($medAgg), $medAgg), 0, 5);

        // Collect bundling opportunities from insights_json
        $bundlingRows = SalesAnalysis::where('status', 'extracted')
            ->whereNotNull('insights_json')
            ->latest()
            ->limit(10)
            ->pluck('insights_json');

        $bundling = [];
        foreach ($bundlingRows as $ins) {
            if (!is_array($ins)) continue;
            foreach ($ins['oportunidades_bundling'] ?? [] as $b) {
                $key = implode(' + ', $b['combo'] ?? []);
                if ($key && !isset($bundling[$key])) {
                    $bundling[$key] = $b;
                }
                if (count($bundling) >= 3) break 2;
            }
        }

        // Restock alerts
        $restockRows = SalesAnalysis::where('status', 'extracted')
            ->whereNotNull('insights_json')
            ->latest()
            ->limit(5)
            ->pluck('insights_json');

        $restock = [];
        foreach ($restockRows as $ins) {
            if (!is_array($ins)) continue;
            foreach ($ins['prioridad_alta'] ?? [] as $item) {
                if (($item['tipo'] ?? '') === 'REABASTECIMIENTO' && count($restock) < 3) {
                    $restock[] = $item;
                }
            }
        }

        return compact('total', 'done', 'pending', 'topMeds', 'bundling', 'restock');
    }
}
