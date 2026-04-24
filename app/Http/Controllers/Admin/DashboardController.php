<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        $stats = [
            'orders_today' => Order::whereDate('created_at', $today)->count(),
            'active_orders' => Order::whereNotIn('status', ['ready', 'delivered'])->count(),
            'completed_today' => Order::whereDate('updated_at', $today)->where('status', 'delivered')->count(),
            'revenue_today' => Order::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total_price'),
            'revenue_month' => Order::whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->where('payment_status', 'paid')->sum('total_price'),
            'revenue_total' => Order::where('payment_status', 'paid')->sum('total_price'),
        ];

        $recentOrders = Order::latest()->take(10)->get();

        // Data for Chart.js - weekly orders count
        $weeklyOrders = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->get();

        // Daily revenue for chart (last 7 days)
        $dailyRevenue = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'weeklyOrders', 'dailyRevenue'));
    }
}
