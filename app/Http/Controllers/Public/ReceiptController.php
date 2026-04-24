<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ReceiptController extends Controller
{
    public function download($order_code)
    {
        $order = Order::with('service')->where('order_code', $order_code)->firstOrFail();
        
        // Block receipt if payment is not confirmed AND user is not admin
        if ($order->payment_status !== 'paid' && !auth()->check()) {
            abort(403, 'Kwitansi hanya dapat dicetak setelah pembayaran dikonfirmasi oleh admin.');
        }
        
        $settings = Setting::pluck('value', 'key');
        
        $qrcode = base64_encode(QrCode::format('svg')->size(80)->errorCorrection('H')->generate(url('/lacak?resi=' . $order->order_code)));

        // Load stamp image as base64 if exists
        $stampBase64 = null;
        if (!empty($settings['receipt_stamp'])) {
            $stampPath = public_path($settings['receipt_stamp']);
            if (file_exists($stampPath)) {
                $stampBase64 = base64_encode(file_get_contents($stampPath));
                $ext = pathinfo($stampPath, PATHINFO_EXTENSION);
                $stampBase64 = "data:image/{$ext};base64,{$stampBase64}";
            }
        }

        $pdf = Pdf::loadView('receipts.receipt', compact('order', 'settings', 'qrcode', 'stampBase64'))
                  ->setPaper([0, 0, 396, 612], 'portrait'); // Custom: 5.5 x 8.5 inch (half-letter, compact)

        return $pdf->stream('Kwitansi-' . $order->order_code . '.pdf');
    }
}
