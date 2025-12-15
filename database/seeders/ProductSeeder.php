<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Category::where('slug', 'elektronik')->first();
        $kendaraan = Category::where('slug', 'kendaraan')->first();
        $fashion = Category::where('slug', 'fashion')->first();
        $koleksi = Category::where('slug', 'koleksi')->first();

        $products = [
            [
                'name' => 'iPhone 15 Pro Max 256GB',
                'category_id' => $elektronik->id,
                'price' => 18500000,
                'original_price' => 22000000,
                'description' => 'iPhone 15 Pro Max dengan kondisi sempurna. Layar Super Retina XDR 6.7 inci, chip A17 Pro, sistem kamera pro 48MP. Termasuk charger original dan kotak.',
                'specifications' => json_encode([
                    'Storage' => '256GB',
                    'Warna' => 'Natural Titanium',
                    'Layar' => '6.7" Super Retina XDR',
                    'Chip' => 'A17 Pro',
                    'Kamera' => '48MP + 12MP + 12MP',
                    'Baterai' => '4422 mAh',
                ]),
                'condition' => 'Bekas - Like New',
                'location' => 'Jakarta Selatan',
                'warranty' => 'Garansi Toko 3 Bulan',
                'is_featured' => true,
            ],
            [
                'name' => 'MacBook Pro 14" M3 Pro',
                'category_id' => $elektronik->id,
                'price' => 28000000,
                'original_price' => 35000000,
                'description' => 'MacBook Pro 14 inci dengan chip M3 Pro. Performa luar biasa untuk profesional kreatif. RAM 18GB, SSD 512GB.',
                'specifications' => json_encode([
                    'Chip' => 'Apple M3 Pro',
                    'RAM' => '18GB Unified Memory',
                    'Storage' => '512GB SSD',
                    'Layar' => '14.2" Liquid Retina XDR',
                    'Baterai' => 'Hingga 17 jam',
                ]),
                'condition' => 'Bekas - Like New',
                'location' => 'Bandung',
                'warranty' => 'Garansi Toko 6 Bulan',
                'is_featured' => true,
            ],
            [
                'name' => 'Honda CBR 250RR 2023',
                'category_id' => $kendaraan->id,
                'price' => 62000000,
                'original_price' => 78000000,
                'description' => 'Honda CBR 250RR tahun 2023 dengan kondisi mulus. Kilometer rendah, servis rutin di bengkel resmi Honda.',
                'specifications' => json_encode([
                    'Tahun' => '2023',
                    'Kilometer' => '3.500 km',
                    'Mesin' => '249.7cc DOHC',
                    'Transmisi' => '6 Speed',
                    'Warna' => 'Tricolor',
                ]),
                'condition' => 'Bekas - Like New',
                'location' => 'Surabaya',
                'warranty' => 'Garansi Mesin 1 Bulan',
                'is_featured' => true,
            ],
            [
                'name' => 'Rolex Submariner Date',
                'category_id' => $koleksi->id,
                'price' => 185000000,
                'original_price' => 220000000,
                'description' => 'Rolex Submariner Date authentic dengan box dan sertifikat lengkap. Kondisi 95% seperti baru.',
                'specifications' => json_encode([
                    'Reference' => '126610LN',
                    'Movement' => 'Calibre 3235',
                    'Case' => '41mm Oystersteel',
                    'Water Resistance' => '300m',
                    'Tahun' => '2022',
                ]),
                'condition' => 'Bekas - Like New',
                'location' => 'Jakarta Pusat',
                'warranty' => 'Garansi Internasional',
                'is_featured' => true,
            ],
            [
                'name' => 'Louis Vuitton Neverfull MM',
                'category_id' => $fashion->id,
                'price' => 15500000,
                'original_price' => 24000000,
                'description' => 'Tas Louis Vuitton Neverfull MM authentic. Dilengkapi dustbag, box, dan receipt.',
                'specifications' => json_encode([
                    'Material' => 'Monogram Canvas',
                    'Ukuran' => '32 x 29 x 17 cm',
                    'Warna' => 'Brown/Beige',
                    'Hardware' => 'Golden Brass',
                ]),
                'condition' => 'Bekas - Baik',
                'location' => 'Jakarta Selatan',
                'warranty' => 'Garansi Authenticity',
                'is_featured' => false,
            ],
            [
                'name' => 'Sony PlayStation 5 Digital',
                'category_id' => $elektronik->id,
                'price' => 5800000,
                'original_price' => 7500000,
                'description' => 'PS5 Digital Edition dengan 2 controller. Termasuk 3 game digital: Spider-Man 2, God of War Ragnarok, Horizon Forbidden West.',
                'specifications' => json_encode([
                    'Storage' => '825GB SSD',
                    'Resolusi' => 'Hingga 4K 120fps',
                    'Controller' => '2x DualSense',
                    'Game' => '3 Game Digital',
                ]),
                'condition' => 'Bekas - Like New',
                'location' => 'Yogyakarta',
                'warranty' => 'Garansi Toko 1 Bulan',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'slug' => Str::slug($product['name']),
            ]));
        }
    }
}
