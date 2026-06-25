<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Prescription;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $recentOrders = Order::with('items')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $pendingPrescriptions = Prescription::where('user_id', $user->id)
            ->where('status', 'pendiente')
            ->count();

        $totalOrders  = Order::where('user_id', $user->id)->count();
        $totalSpent   = Order::where('user_id', $user->id)
            ->whereNotIn('status', ['cancelado'])
            ->sum('total');

        return view('dashboard', compact('recentOrders', 'pendingPrescriptions', 'totalOrders', 'totalSpent'));
    }
}
