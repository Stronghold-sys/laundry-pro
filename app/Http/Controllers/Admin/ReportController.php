<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();

        $query = Order::with('service')->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid');

        $orders = $query->latest()->get();

        $totalRevenue = $orders->sum('total_price');
        $totalOrders = $orders->count();

        // Data for Chart
        $revenueData = Order::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.index', compact('orders', 'totalRevenue', 'totalOrders', 'startDate', 'endDate', 'revenueData'));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();

        $orders = Order::with('service')->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->latest()
            ->get();

        $totalRevenue = $orders->sum('total_price');
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', compact('orders', 'totalRevenue', 'startDate', 'endDate'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Pendapatan-' . $startDate->format('dMy') . '-' . $endDate->format('dMy') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();

        $orders = Order::with('service')->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->latest()
            ->get();

        $filename = 'Laporan-Pendapatan-' . $startDate->format('dMy') . '-' . $endDate->format('dMy') . '.xls';

        return response()
            ->view('admin.reports.excel', compact('orders', 'startDate', 'endDate'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function resetData()
    {
        // Reset only orders and logs for safety, or everything?
        // User said "reset semua data baik itu total pendapatan"
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Order::truncate();
        \App\Models\OrderStatusLog::truncate();
        \App\Models\WaLog::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return back()->with('success', 'Seluruh data transaksi dan pendapatan telah berhasil direset ke nol.');
    }
}
