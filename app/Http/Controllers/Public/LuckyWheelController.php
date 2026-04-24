<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Models\Setting;
use App\Models\GameSpin;
use App\Jobs\SendWhatsAppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LuckyWheelController extends Controller
{
    public function spin(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits_between:10,15'
        ]);

        $phone = $request->phone;
        $sessionId = session()->getId();
        
        // Find or create record for this phone number
        $spinRecord = GameSpin::where('phone_number', $phone)->first();
        $today = Carbon::today();

        if ($spinRecord) {
            // Check if last spin was before today - if so, reset count
            if ($spinRecord->last_spin_date && $spinRecord->last_spin_date->lt($today)) {
                $spinRecord->spin_count = 0;
                $spinRecord->last_spin_date = $today;
            }
        } else {
            $spinRecord = new GameSpin();
            $spinRecord->phone_number = $phone;
            $spinRecord->session_id = $sessionId;
            $spinRecord->spin_count = 0;
            $spinRecord->last_spin_date = $today;
        }

        $maxSpins = (int) Setting::get('wheel_max_spins', 2);
        if ($spinRecord->spin_count >= $maxSpins) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, nomor ' . $phone . ' sudah mencapai batas ' . $maxSpins . ' putaran hari ini. Silakan coba lagi besok!'
            ]);
        }

        // Difficulty / Win Rate (0-100)
        $winRate = (int) Setting::get('wheel_win_rate', 75);
        $isWinner = rand(1, 100) <= $winRate;

        // Get available prizes from vouchers marked as 'in_game'
        $gameVouchers = Voucher::where('is_in_game', true)->where('is_active', true)->get();

        if ($isWinner && $gameVouchers->count() > 0) {
            $targetVoucher = $gameVouchers->random();
            $prize = [
                'label' => ($targetVoucher->type == 'percent' ? $targetVoucher->value . '%' : 'Rp' . number_format($targetVoucher->value)),
                'value' => $targetVoucher->value,
                'type' => $targetVoucher->type
            ];
        } else {
            $prize = ['label' => 'ZONK', 'value' => 0, 'type' => 'zonk'];
        }

        $spinRecord->spin_count++;
        $spinRecord->last_spin_date = $today;
        $spinRecord->save();

        $voucherCode = null;
        $expiryDate = null;

        if ($prize['type'] !== 'zonk') {
            $expiryDays = (int) Setting::get('wheel_expiry_days', 30);
            $expiryDate = Carbon::now()->addDays($expiryDays);
            $voucherCode = 'PROMO-' . strtoupper(Str::random(6));

            Voucher::create([
                'code' => $voucherCode,
                'description' => 'Hadiah Game Lucky Wheel (' . $prize['label'] . ')',
                'type' => $targetVoucher->type,
                'value' => $targetVoucher->value,
                'min_order' => $targetVoucher->min_order,
                'max_uses' => 1,
                'used_count' => 0,
                'start_date' => Carbon::now(),
                'is_active' => true,
                'is_personal' => true,
                'is_in_game' => false,
                'phone_number' => $phone, // Bind to phone
                'expires_at' => $expiryDate
            ]);

            // Send WhatsApp Notification
            $this->sendWinNotification($phone, $voucherCode, $prize['label'], $expiryDate);
        }

        return response()->json([
            'success' => true,
            'prize' => $prize,
            'code' => $voucherCode,
            'expires_at' => $expiryDate ? $expiryDate->format('d M Y') : null,
            'remaining_spins' => $maxSpins - $spinRecord->spin_count
        ]);
    }

    private function sendWinNotification($phone, $code, $label, $expiryDate)
    {
        $businessName = Setting::get('business_name', 'Laundry Pro');
        $expiryStr = $expiryDate->format('d M Y');
        $url = url('/');

        $message = "🎉 *SELAMAT! ANDA MENANG!* 🎉\n\n"
                 . "Halo Kak, keberuntungan memihak Anda hari ini di *{$businessName}*! Anda baru saja memenangkan hadiah dari Lucky Wheel:\n\n"
                 . "🎁 Hadiah: *Voucher {$label}*\n"
                 . "🎟️ Kode Voucher: *{$code}*\n"
                 . "📅 Berlaku Hingga: *{$expiryStr}*\n\n"
                 . "Voucher ini sudah otomatis terkunci ke nomor WhatsApp Anda. Gunakan kode ini saat membuat pesanan berikutnya di website kami:\n"
                 . "{$url}/pesan\n\n"
                 . "Terima kasih sudah bermain, kami tunggu cuciannya ya Kak! 😊\n\n"
                 . "Salam hangat,\n"
                 . "*Tim {$businessName}*";

        // Dispatch notification
        SendWhatsAppNotification::dispatch($phone, $message);
    }
}
