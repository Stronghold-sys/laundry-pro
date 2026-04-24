<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\WaLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public function send($phone, $message, $orderId = null, $fileUrl = null)
    {
        $token = Setting::get('fonnte_token', 'CpJ7L8M8TfwCVy2k2m6C');
        
        // Format phone number to 628
        $formattedPhone = $this->formatPhoneNumber($phone);

        $payload = [
            'target' => $formattedPhone,
            'message' => $message,
            'delay' => '2',
        ];

        if ($fileUrl) {
            $payload['url'] = $fileUrl;
        }

        try {
            Log::info("Fonnte Send Attempt to {$formattedPhone}" . ($fileUrl ? " with file" : ""));
            
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->connectTimeout(30)->timeout(60)->retry(3, 200)->withoutVerifying()->post('https://api.fonnte.com/send', $payload);

            $body = $response->json();
            $success = $response->successful() && ($body['status'] ?? false);
            
            // Retry WITHOUT file if failed and it was a media request (for Free Package support)
            if (!$success && $fileUrl && isset($body['reason']) && str_contains(strtolower($body['reason']), 'free package')) {
                Log::warning("Fonnte failed with file on Free Package. Retrying without file...");
                unset($payload['url']);
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->connectTimeout(30)->timeout(60)->retry(3, 200)->withoutVerifying()->post('https://api.fonnte.com/send', $payload);
                $body = $response->json();
                $success = $response->successful() && ($body['status'] ?? false);
            }

            Log::info("Fonnte Final Response: " . json_encode($body));
            
            WaLog::create([
                'order_id' => $orderId,
                'phone' => $formattedPhone,
                'message' => $message,
                'status' => $success ? 'success' : 'failed',
                'error_message' => $success ? null : json_encode($body),
                'sent_at' => now(),
            ]);

            return $success;
        } catch (\Exception $e) {
            Log::error("Fonnte Error: " . $e->getMessage());
            \App\Models\WaLog::create([
                'order_id' => $orderId,
                'phone' => $formattedPhone,
                'message' => $message,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'sent_at' => now(),
            ]);
            return false;
        }
    }

    private function formatPhoneNumber($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }
}
