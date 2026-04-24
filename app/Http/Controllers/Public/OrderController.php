<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use App\Models\DurationOption;
use App\Models\Voucher;
use App\Models\Setting;
use App\Models\OrderStatusLog;
use App\Jobs\SendWhatsAppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create()
    {
        $services = Service::where('is_active', true)->get();
        $durations = DurationOption::where('is_active', true)->get();
        $settings = Setting::pluck('value', 'key');
        
        return view('public.order', compact('services', 'durations', 'settings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
            'weight_kg' => 'required|numeric|min:0.1',
            'duration_id' => 'required|exists:duration_options,id',
            'payment_method' => 'required|in:QRIS,COD',
            'payment_proof' => 'required_if:payment_method,QRIS|nullable|image|max:2048',
            'order_type' => 'required|in:pickup_delivery,drop_off',
            'pickup_time' => 'required_if:order_type,pickup_delivery',
        ]);

        $service = Service::find($request->service_id);
        $duration = DurationOption::find($request->duration_id);
        
        $subtotal = $request->weight_kg * $service->price_per_kg * $duration->multiplier_price;
        $discount = 0;

        if ($request->voucher_code) {
            $voucher = Voucher::where('code', $request->voucher_code)
                ->where('is_active', true)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->first();

            if ($voucher && $subtotal >= $voucher->min_order && ($voucher->max_uses == 0 || $voucher->used_count < $voucher->max_uses)) {
                // Check if voucher is tied to a specific phone
                if ($voucher->phone_number && $voucher->phone_number !== $request->customer_phone) {
                    $discount = 0;
                } else {
                    if ($voucher->type === 'percent') {
                        $discount = $subtotal * ($voucher->value / 100);
                    } else {
                        $discount = $voucher->value;
                    }
                    $voucher->increment('used_count');
                }
            }
        }

        $delivery_fee = $request->order_type === 'pickup_delivery' ? 10000 : 0;
        $total = $subtotal - $discount + $delivery_fee;
        $orderCode = 'LDR-' . date('Ym') . '-' . strtoupper(Str::random(6));

        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = time() . '_proof_' . $file->getClientOriginalName();
            $targetDir = public_path('uploads/payments');
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
            $file->move($targetDir, $filename);
            $paymentProofPath = 'uploads/payments/' . $filename;
        }

        // Status logic
        $status = 'pending';
        $paymentStatus = 'unpaid';
        if ($request->payment_method !== 'COD') {
            // Non-cash status as requested
            $paymentStatus = 'waiting_verification';
        }

        $order = Order::create([
            'order_code' => $orderCode,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'service_id' => $service->id,
            'weight_kg' => $request->weight_kg,
            'duration_option' => $duration->name,
            'notes' => $request->notes,
            'voucher_code' => $request->voucher_code,
            'discount_amount' => $discount,
            'subtotal' => $subtotal,
            'total_price' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => $paymentStatus,
            'status' => $status,
            'payment_proof' => $paymentProofPath,
            'order_type' => $request->order_type ?? 'drop_off',
            'pickup_time' => $request->pickup_time,
            'delivery_fee' => $delivery_fee,
        ]);

        // Create log
        OrderStatusLog::create([
            'order_id' => $order->id,
            'status' => $status,
            'note' => $paymentStatus === 'waiting_verification' ? 'Pesanan dibuat (Menunggu Verifikasi Pembayaran)' : 'Pesanan baru dibuat (Belum Bayar).',
        ]);

        // Send WhatsApp with PDF Receipt
        $this->sendOrderNotificationWithPdf($order);

        return redirect()->route('order.success', $order->order_code);
    }

    private function sendOrderNotificationWithPdf($order)
    {
        $businessName = Setting::get('business_name', 'Laundry Pro');
        $closeTime = Setting::get('store_close_time', '20:00');
        $pickupEstimation = Setting::get('pickup_estimation_time', '30 - 60 Menit');
        $url = url('/');
        $receiptUrl = route('receipt.download', $order->order_code);

        $statusText = $order->payment_status === 'waiting_verification' ? '*Menunggu Verifikasi Admin*' : '*Belum Bayar*';
        
        $instructionText = "";
        if ($order->order_type === 'pickup_delivery') {
            $instructionText = "🛵 *Layanan Antar Jemput*\nMohon siapkan pakaian Anda. Kurir kami akan segera meluncur ke lokasi Anda dalam estimasi waktu *{$pickupEstimation}*.\n\n";
        } else {
            $businessAddress = Setting::get('business_address', '-');
            $instructionText = "🏪 *Layanan Drop-off*\nMohon antarkan pakaian Anda ke toko kami yang berlokasi di:\n📍 *{$businessAddress}*\n\nKami tunggu kedatangan Anda sebelum jam tutup toko pada pukul *{$closeTime} WIB* ya kak.\n\n";
        }

        $message = "Halo kak *{$order->customer_name}*, terima kasih sudah mempercayakan cuciannya di *{$businessName}*! 😊\n\n"
                 . "Pesanan Anda telah kami terima dengan detail berikut:\n"
                 . "🏷️ *No. Resi: {$order->order_code}*\n"
                 . "💳 Status Pembayaran: {$statusText}\n\n"
                 . "📦 *Rincian Pesanan:*\n"
                 . "- Layanan: {$order->service->name}\n"
                 . "- Durasi: {$order->duration_option}\n"
                 . "- Total Tagihan: *Rp " . number_format($order->total_price) . "*\n\n"
                 . $instructionText
                 . "🧾 *Kwitansi Resmi PDF:*\n"
                 . "Bisa kakak unduh dan simpan melalui link di bawah ini.\n\n"
                 . "🔍 *Lacak Status Cucian:*\n"
                 . "Pantau terus proses pengerjaan pakaian kakak di:\n"
                 . "{$url}/lacak?resi={$order->order_code}\n\n"
                 . "Jika ada pertanyaan, jangan ragu untuk membalas pesan ini ya kak.\n"
                 . "Salam hangat, Tim *{$businessName}*";

        // DispatchSync for instant delivery during testing
        SendWhatsAppNotification::dispatchSync($order->customer_phone, $message, $order->id, $receiptUrl);
    }

    public function success($order_code)
    {
        $order = Order::with('service')->where('order_code', $order_code)->firstOrFail();
        $settings = Setting::pluck('value', 'key');
        return view('public.order_success', compact('order', 'settings'));
    }

    public function validateVoucher(Request $request)
    {
        $voucher = Voucher::where('code', $request->code)
            ->where('is_active', true)
            ->where(function($q) {
                $q->where('expires_at', '>=', now())
                  ->orWhere(function($q2) {
                      $q2->whereNull('expires_at')
                         ->where('start_date', '<=', now())
                         ->where('end_date', '>=', now());
                  });
            })
            ->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak valid atau kadaluarsa.']);
        }

        // Check Phone Number binding
        if ($voucher->phone_number) {
            if (!$request->phone) {
                return response()->json(['valid' => false, 'message' => 'Harap masukkan nomor WhatsApp Anda terlebih dahulu di form Informasi Pelanggan!']);
            }
            
            if ($voucher->phone_number !== $request->phone) {
                $last4 = substr($voucher->phone_number, -4);
                return response()->json([
                    'valid' => false, 
                    'message' => "Voucher ini tidak terdaftar untuk nomor {$request->phone}. Voucher ini hanya untuk nomor yang berakhiran ...{$last4}."
                ]);
            }
        }

        if ($request->subtotal < $voucher->min_order) {
            return response()->json(['valid' => false, 'message' => 'Minimal order Rp ' . number_format($voucher->min_order) . ' untuk voucher ini.']);
        }

        if ($voucher->max_uses > 0 && $voucher->used_count >= $voucher->max_uses) {
            return response()->json(['valid' => false, 'message' => 'Kuota voucher sudah habis.']);
        }

        $discount = 0;
        if ($voucher->type === 'percent') {
            $discount = $request->subtotal * ($voucher->value / 100);
        } else {
            $discount = $voucher->value;
        }

        return response()->json([
            'valid' => true,
            'discount_amount' => $discount,
            'message' => 'Voucher berhasil dipasang!'
        ]);
    }

    private function sendOrderNotification($order)
    {
        $businessName = Setting::get('business_name', 'Laundry Pro');
        $url = url('/');

        $message = "Halo *{$order->customer_name}*, terima kasih sudah memesan di *{$businessName}*!\n\n"
                 . "Pesanan Anda telah kami terima.\n"
                 . "*No. Resi: {$order->order_code}*\n\n"
                 . "Detail Pesanan:\n"
                 . "- Layanan: {$order->service->name}\n"
                 . "- Durasi: {$order->duration_option}\n"
                 . "- Estimasi Berat: {$order->weight_kg} kg\n"
                 . "- Tipe Order: " . ($order->order_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop-off') . "\n";
        
        if ($order->order_type === 'pickup_delivery') {
            $message .= "- Jadwal Pickup: " . \Carbon\Carbon::parse($order->pickup_time)->format('d M Y, H:i') . " WIB\n";
        }

        $message .= "- Total Pembayaran: *Rp " . number_format($order->total_price) . "*\n"
                 . "- Metode Bayar: {$order->payment_method}\n\n";

        if ($order->payment_method === 'COD') {
            $message .= "Kurir kami akan datang sesuai jadwal jika Anda memilih antar-jemput.\n\n";
        } else {
            $message .= "Mohon segera lakukan pembayaran dan upload bukti transfer di website agar segera diproses.\n\n";
        }

        $message .= "Lacak pesanan Anda kapan saja di:\n"
                 . "{$url}/lacak?resi={$order->order_code}\n\n"
                 . "Hubungi kami jika ada pertanyaan.\n"
                 . "Salam, Tim *{$businessName}*";

        SendWhatsAppNotification::dispatch($order->customer_phone, $message, $order->id);
    }
}
