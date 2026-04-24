<?php

use App\Services\FonnteService;
use App\Models\Setting;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$phone = '085383876822';
$message = "Test Notifikasi WhatsApp dari Sistem Laundry Pro Antigravity.\nStatus: Berhasil Terintegrasi!";

echo "Mengirim pesan ke $phone...\n";

$service = new FonnteService();
$result = $service->send($phone, $message);

if ($result) {
    echo "SUKSES: Pesan terkirim ke Fonnte.\n";
} else {
    echo "GAGAL: Silakan cek wa_logs atau token Anda.\n";
}
