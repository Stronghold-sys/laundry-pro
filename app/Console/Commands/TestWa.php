<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FonnteService;
use App\Models\Setting;

class TestWa extends Command
{
    protected $signature = 'test:wa {phone}';
    protected $description = 'Test WA notification to specific number';

    public function handle()
    {
        $phone = $this->argument('phone');
        $token = Setting::get('fonnte_token');
        
        $this->info("Mengirim pesan ke $phone menggunakan token: " . ($token ? 'ADA' : 'TIDAK ADA'));
        
        $message = "Halo! Ini adalah pesan TEST dari Laundry Pro.\nJika Anda menerima ini, berarti sistem WA Anda sudah AKTIF dan SIAP digunakan.\n\nNomor: $phone\nToken: $token";
        
        $service = new FonnteService();
        $result = $service->send($phone, $message);
        
        if ($result) {
            $this->info('Pesan berhasil dikirim!');
        } else {
            $this->error('Pesan gagal dikirim. Cek logs.');
        }
    }
}
