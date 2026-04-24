<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Default
        User::updateOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name' => 'Admin Laundry Pro',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Services
        $services = [
            [
                'name' => 'Cuci Lipat',
                'description' => 'Layanan cuci bersih dan lipat rapi. Cocok untuk pakaian harian.',
                'price_per_kg' => 7000,
                'image' => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?w=800&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Setrika',
                'description' => 'Pakaian dicuci bersih, dikeringkan, dan disetrika licin.',
                'price_per_kg' => 10000,
                'image' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=800&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'Dry Cleaning',
                'description' => 'Perawatan khusus untuk jas, kebaya, dan pakaian formal lainnya.',
                'price_per_kg' => 25000,
                'image' => 'https://images.unsplash.com/photo-1589758438368-0ad531db3366?w=800&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'Bed Cover & Selimut',
                'description' => 'Cuci bersih bed cover dan selimut besar Anda.',
                'price_per_kg' => 15000,
                'image' => 'https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?w=800&q=80',
                'is_active' => true,
            ],
        ];

        foreach ($services as $s) {
            DB::table('services')->updateOrInsert(['name' => $s['name']], array_merge($s, ['updated_at' => now()]));
        }

        // Duration Options
        $durations = [
            ['name' => 'Reguler', 'label' => '3-4 Hari', 'multiplier_price' => 1.00, 'estimated_hours' => 72, 'is_active' => true],
            ['name' => 'Same Day', 'label' => 'Selesai Hari Ini', 'multiplier_price' => 1.30, 'estimated_hours' => 24, 'is_active' => true],
            ['name' => 'Express', 'label' => '8 Jam', 'multiplier_price' => 1.60, 'estimated_hours' => 8, 'is_active' => true],
            ['name' => 'Super Express', 'label' => '3 Jam', 'multiplier_price' => 2.00, 'estimated_hours' => 3, 'is_active' => true],
            ['name' => 'Kilat', 'label' => '1 Jam', 'multiplier_price' => 2.50, 'estimated_hours' => 1, 'is_active' => true],
        ];

        foreach ($durations as $d) {
            DB::table('duration_options')->updateOrInsert(['name' => $d['name']], array_merge($d, ['updated_at' => now()]));
        }

        // Vouchers
        $vouchers = [
            [
                'code' => 'PROMOHEMAT',
                'description' => 'Diskon 20% untuk pengguna baru',
                'type' => 'percent',
                'value' => 20,
                'min_order' => 50000,
                'max_uses' => 100,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'LAUNDRYMANTAP',
                'description' => 'Potongan 10rb minimal order 100rb',
                'type' => 'fixed',
                'value' => 10000,
                'min_order' => 100000,
                'max_uses' => 50,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $v) {
            DB::table('vouchers')->updateOrInsert(['code' => $v['code']], array_merge($v, ['updated_at' => now()]));
        }

        // Banners
        $banners = [
            [
                'title' => 'Diskon 30% Cuci Kering',
                'subtitle' => 'Promo Spesial Ramadhan - Bersih Maksimal Harga Minimal',
                'image' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?q=80&w=2071&auto=format&fit=crop',
                'link' => '/order',
                'is_active' => true,
            ],
            [
                'title' => 'Gratis Antar Jemput',
                'subtitle' => 'Khusus area dalam kota dengan minimal order Rp 50.000',
                'image' => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?q=80&w=2070&auto=format&fit=crop',
                'link' => '/order',
                'is_active' => true,
            ],
            [
                'title' => 'Layanan Kilat 3 Jam',
                'subtitle' => 'Pakaian bersih dan rapi dalam waktu singkat, solusi untuk Anda yang sibuk.',
                'image' => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?q=80&w=2071&auto=format&fit=crop',
                'link' => '/order',
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            DB::table('banners')->updateOrInsert(['title' => $b['title']], array_merge($b, ['updated_at' => now()]));
        }

        // Run Other Seeders
        $this->call([
            SettingSeeder::class,
        ]);
    }
}
