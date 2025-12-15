<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Gadget, laptop, smartphone dan elektronik lainnya'],
            ['name' => 'Kendaraan', 'description' => 'Mobil, motor dan kendaraan lainnya'],
            ['name' => 'Properti', 'description' => 'Rumah, apartemen, tanah dan properti lainnya'],
            ['name' => 'Fashion', 'description' => 'Pakaian, tas, sepatu branded'],
            ['name' => 'Koleksi', 'description' => 'Barang antik, seni dan koleksi langka'],
            ['name' => 'Perhiasan', 'description' => 'Emas, berlian dan perhiasan mewah'],
        ];

        foreach ($categories as $index => $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'sort_order' => $index,
            ]);
        }
    }
}
