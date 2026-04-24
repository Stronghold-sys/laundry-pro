<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $order = null;
        if ($request->resi) {
            $order = Order::with(['service', 'statusLogs' => function($query) {
                $query->orderBy('created_at', 'desc');
            }])->where('order_code', $request->resi)->first();
            
            if (!$order && $request->isMethod('post')) {
                return back()->with('error', 'Nomor resi tidak ditemukan.');
            }
        }

        return view('public.tracking', compact('order'));
    }
}
