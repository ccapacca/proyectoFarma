<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '30');
        $from   = now()->subDays($period)->startOfDay();

        $salesByDay = Order::where('status', '!=', 'cancelado')
            ->where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $from)
            ->where('orders.status', '!=', 'cancelado')
            ->select('products.name', 'products.sku',
                DB::raw('SUM(order_items.quantity) as units_sold'),
                DB::raw('SUM(order_items.quantity * order_items.price_at_time) as revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $salesByCategory = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $from)
            ->where('orders.status', '!=', 'cancelado')
            ->select('categories.name', DB::raw('SUM(order_items.quantity * order_items.price_at_time) as revenue'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->get();

        $newUsers = User::where('created_at', '>=', $from)->where('role', 'cliente')->count();

        $summary = [
            'total_revenue'  => Order::where('created_at', '>=', $from)->where('status', '!=', 'cancelado')->sum('total'),
            'total_orders'   => Order::where('created_at', '>=', $from)->count(),
            'new_users'      => $newUsers,
            'avg_order'      => Order::where('created_at', '>=', $from)->where('status', '!=', 'cancelado')->avg('total'),
        ];

        $lowStockProducts = Product::where('stock_quantity', '<', 10)->orderBy('stock_quantity')->get();

        return view('admin.reports.index', compact(
            'salesByDay', 'topProducts', 'salesByCategory', 'summary', 'lowStockProducts', 'period'
        ));
    }
}
