<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'business_name' => 'Laundry Pro Indonesia',
            'business_tagline' => 'Bersih, Wangi, dan Profesional',
            'business_email' => 'contact@laundrypro.com',
            'business_whatsapp' => '085383876822',
            'business_address' => 'Jl. Laundry Professional No. 123, Kota Anda',
            'business_hours' => 'Setiap Hari: 08:00 - 20:00',
            'bank_name' => 'BCA',
            'bank_account' => '1234567890',
            'bank_owner' => 'ADMIN LAUNDRY PRO',
            'fonnte_token' => 'CpJ7L8M8TfwCVy2k2m6C',
            'instagram_url' => 'https://instagram.com/laundrypro',
            'facebook_url' => 'https://facebook.com/laundrypro',
            'tiktok_url' => 'https://tiktok.com/@laundrypro',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
