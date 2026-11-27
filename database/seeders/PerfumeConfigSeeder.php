<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PerfumeConfigSeeder extends Seeder
{
    public function run(): void
    {
        $updates = [
            'config_company' => 'SalimApps Perfume',
            'config_description' => 'Sistem Informasi Penjualan Toko & Grosir Parfum (Retail & Grosir B2B)',
            'config_announcement_text' => 'Selamat Datang di SalimApps Perfume - Pusat Grosir & Retail Bibit Parfum',
            'config_whatsapp_title' => 'CS SalimApps Perfume',
            'config_whatsapp_description' => 'Konsultasi bibit parfum, racikan aroma, atau pemesanan grosir',
            'config_whatsapp_message' => 'Halo Admin SalimApps Perfume, saya ingin bertanya terkait produk parfum dan harga grosir.',
        ];

        foreach ($updates as $key => $value) {
            DB::table('configs')->where('key', $key)->update([
                'value' => $value,
                'updated_at' => now(),
            ]);
        }

        $sliders = [
            [
                'image' => 'uploads/images/default/sliders/hero-carousel-1.jpg',
                'title' => 'Pusat Grosir Bibit & Biang Parfum Berkualitas',
                'description' => 'Menyediakan aneka bibit parfum murni impor terlengkap (Luzi, Mane, Iberchem, CPL Aromas, dll.) untuk kebutuhan toko, reseller, dan industri fragrance.',
                'url' => '#',
            ],
            [
                'image' => 'uploads/images/default/sliders/hero-carousel-2.jpg',
                'title' => 'Layanan Racik Parfum Custom & Eceran',
                'description' => 'Kemudahan racik parfum dengan formulasi presisi, pilihan botol eksklusif (spray, roll-on), dan pelarut aroma berkualitas tinggi (Absolute, Solfior).',
                'url' => '#',
            ],
            [
                'image' => 'uploads/images/default/sliders/hero-carousel-3.jpg',
                'title' => 'Paket Usaha & Suplai Grosir Lengkap',
                'description' => 'Tingkatkan bisnis parfum Anda bersama kami. Dapatkan skema harga bertingkat khusus grosir, botol spray/roll-on, aksesoris, dan dukungan stok konsisten.',
                'url' => '#',
            ],
        ];

        DB::table('configs')->where('key', 'design_slider')->update([
            'value' => json_encode($sliders, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }
}
