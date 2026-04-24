<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\Setting;
use App\Jobs\SendWhatsAppNotification;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('service')->latest();

        if ($request->status) {
            $orders->where('status', $request->status);
        }
        if ($request->order_type) {
            $orders->where('order_type', $request->order_type);
        }
        if ($request->search) {
            $orders->where(function ($q) use ($request) {
                $q->where('order_code', 'like', "%{$request->search}%")
                    ->orWhere('customer_name', 'like', "%{$request->search}%")
                    ->orWhere('customer_phone', 'like', "%{$request->search}%");
            });
        }

        $orders = $orders->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with([
            'service',
            'statusLogs' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $newStatus = $request->status;

        $order->update([
            'status' => $newStatus
        ]);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => $newStatus,
            'note' => $request->note ?? "Status diperbarui menjadi " . ucfirst($newStatus)
        ]);

        $this->sendStatusNotification($order, $newStatus, $request->note);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui.']);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function confirmPayment(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $updateData = [
            'payment_status' => 'paid',
            'status' => 'queued' // Automatically move to queue
        ];

        if ($request->has('amount_paid')) {
            $updateData['amount_paid'] = $request->amount_paid;
            $updateData['change_amount'] = $request->change_amount;
        }

        $order->update($updateData);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => 'queued',
            'note' => 'Pembayaran dikonfirmasi oleh Admin. Pesanan masuk dalam antrian pengerjaan.'
        ]);

        $businessName = Setting::get('business_name', 'Laundry Pro');
        $cashDetails = "";
        if ($order->amount_paid > 0) {
            $cashDetails = "Uang Dibayar: Rp " . number_format($order->amount_paid) . "\n"
                . "Kembalian: Rp " . number_format($order->change_amount) . "\n";
        }

        $instruction = ($order->order_type === 'pickup_delivery') 
            ? "Pakaian Anda telah diterima oleh kurir kami dan kini masuk dalam antrian pengerjaan."
            : "Pakaian Anda sudah kami terima di toko dan kini masuk dalam antrian pengerjaan.";

        $message = "Halo kak *{$order->customer_name}*, pembayaran pesanan Anda telah kami terima dan dikonfirmasi! 😊\n\n"
            . "🏷️ *No. Resi: {$order->order_code}*\n"
            . "💰 Total Tagihan: Rp " . number_format($order->total_price) . "\n"
            . $cashDetails
            . "💳 Status Pembayaran: *LUNAS*\n"
            . "🧺 Status Laundry: *ANTRIAN*\n\n"
            . "✨ {$instruction}\n"
            . "🔍 Pantau status laundry Anda di:\n"
            . url('/lacak?resi=' . $order->order_code) . "\n\n"
            . "Terima kasih banyak, Tim *{$businessName}*";

        SendWhatsAppNotification::dispatchSync($order->customer_phone, $message, $order->id);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi dan pesanan masuk antrean.');
    }

    private function sendStatusNotification($order, $status, $note = null)
    {
        $businessName = Setting::get('business_name', 'Laundry Pro');
        $name = $order->customer_name;
        $resi = $order->order_code;
        $message = "";

        switch ($status) {
            case 'queued':
                $message = "Halo {$name}, pesanan *{$resi}* Anda kini sudah masuk dalam *antrian pengerjaan*. Kami akan segera memproses pakaian Anda. Terima kasih atas kesabarannya!";
                break;
            case 'washing':
                $message = "Halo {$name}, kabar baik! Pakaian Anda dengan resi *{$resi}* sedang *dalam proses pencucian* saat ini. Proses berjalan sesuai rencana!";
                break;
            case 'drying':
                $message = "Halo {$name}, pakaian resi *{$resi}* sudah selesai dicuci dan kini sedang *dalam proses pengeringan*. Hampir selesai!";
                break;
            case 'ironing':
                $message = "Halo {$name}, pakaian Anda (*{$resi}*) sudah kering dan kini sedang *disetrika* agar rapi sempurna untuk Anda.";
                break;
            case 'packaging':
                $message = "Halo {$name}, pakaian Anda (*{$resi}*) sudah disetrika rapi dan kini sedang *dikemas* dengan baik.";
                break;
            case 'ready':
                $message = "Halo {$name}, pesanan Anda *sudah siap diambil!*\n\n"
                    . "No. Resi: *{$resi}*\n"
                    . "Pakaian Anda telah selesai diproses dan siap untuk dijemput di tempat kami.\n\n"
                    . "Alamat: " . Setting::get('business_address') . "\n"
                    . "Terima kasih telah menggunakan layanan *{$businessName}*!";
                break;
            case 'delivered':
                $message = "Halo {$name}, pesanan *{$resi}* telah *selesai dan diterima*. Terima kasih sudah mempercayakan pakaian Anda kepada kami! Kami tunggu kunjungan berikutnya. Salam, Tim *{$businessName}*";
                break;
        }

        if ($message) {
            if ($note) {
                $message .= "\n\nCatatan dari kami: {$note}";
            }
            SendWhatsAppNotification::dispatchSync($order->customer_phone, $message, $order->id);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui.']);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function bulkWhatsApp(Request $request)
    {
        $orderIds = $request->order_ids;
        $messageTemplate = $request->message;
        $orders = Order::whereIn('id', $orderIds)->get();
        $pickupEstimation = Setting::get('pickup_estimation_time', '30 - 60 Menit');

        foreach ($orders as $order) {
            $personalizedMessage = str_replace(
                ['{nama}', '{resi}', '{estimasi}'],
                [$order->customer_name, $order->order_code, $pickupEstimation],
                $messageTemplate
            );
            SendWhatsAppNotification::dispatch($order->customer_phone, $personalizedMessage, $order->id);
        }

        return response()->json(['success' => true]);
    }

    public function updateGlobalEstimation(Request $request)
    {
        $request->validate(['estimation' => 'required|string']);

        $setting = Setting::where('key', 'pickup_estimation_time')->first();
        if ($setting) {
            $setting->update(['value' => $request->estimation]);
        } else {
            Setting::create(['key' => 'pickup_estimation_time', 'value' => $request->estimation]);
        }

        return response()->json(['success' => true]);
    }
}
